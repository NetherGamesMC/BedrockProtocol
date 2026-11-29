<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\phpstan\rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\NodeTraverser;
use PhpParser\PrettyPrinter\Standard;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use function sprintf;

/**
 * @implements Rule<Assign>
 */
final class DescribedFieldShapeRule implements Rule{

	private Standard $printer;

	public function __construct(){
		$this->printer = new Standard();
	}

	public function getNodeType() : string{
		return Assign::class;
	}

	public function processNode(Node $node, Scope $scope) : array{
		$context = $scope->getClassReflection();
		if($context === null || (!$context->is(PacketLayout::class) && !$context->is(TypeLayout::class))){
			return [];
		}
		$target = $node->var;
		if(!$target instanceof Node\Expr\PropertyFetch || !$target->name instanceof Node\Identifier){
			return [];
		}
		$class = null;
		foreach($scope->getType($target->var)->getObjectClassReflections() as $reflection){
			if(self::isDescribed($reflection)){
				$class = $reflection;
			}
		}
		if($class === null){
			return [];
		}

		if($this->isDelegatedToASegment($node->expr, $scope)){
			return [];
		}
		$call = $this->findDescriberCall($node->expr, $scope);
		if($call === null){
			return [self::error($target, "must be described through the describer")];
		}
		$first = $call->args[0] ?? null;
		if(!$first instanceof Node\Arg){
			return [self::error($target, "must pass its current value to the describer")];
		}
		$targetCode = $this->printer->prettyPrintExpr($target);

		$visitor = new FieldUseVisitor($this->printer, $targetCode);
		(new NodeTraverser($visitor))->traverse([$first->value]);
		$hasCoalesce = $visitor->hasCoalesce;
		$hasBare = $visitor->hasBare;

		if($hasCoalesce){
			return [];
		}
		$name = $target->name->toString();
		$native = $class->getNativeReflection();
		if($hasBare && $native->hasProperty($name) && $native->getProperty($name)->hasDefaultValue()){
			return [];
		}
		return [self::error($target, "has no default, so it must be passed as `\$x->$name ?? null`")];
	}

	private static function isDescribed(ClassReflection $reflection) : bool{
		for($class = $reflection; $class !== null; $class = $class->getParentClass()){
			if($class->getNativeReflection()->getAttributes(DescribedFields::class) !== []){
				return true;
			}
		}
		return false;
	}

	private static function error(Node\Expr\PropertyFetch $target, string $what) : \PHPStan\Rules\IdentifierRuleError{
		$name = $target->name instanceof Node\Identifier ? $target->name->toString() : "?";
		return RuleErrorBuilder::message(sprintf('The described field $%s %s.', $name, $what))
			->identifier('bedrockProtocol.describedFieldShape')
			->build();
	}

	private function isDelegatedToASegment(Node\Expr $expr, Scope $scope) : bool{
		if(!$expr instanceof MethodCall || !$expr->var instanceof Node\Expr\Variable || $expr->var->name !== 'this'){
			return false;
		}
		$describer = new ObjectType(PacketDescriber::class);
		foreach($expr->args as $arg){
			if($arg instanceof Node\Arg && $describer->isSuperTypeOf($scope->getType($arg->value))->yes()){
				return true;
			}
		}
		return false;
	}

	private function findDescriberCall(Node $expr, Scope $scope) : ?MethodCall{
		$visitor = new DescriberCallVisitor(new ObjectType(PacketDescriber::class), $scope);
		(new NodeTraverser($visitor))->traverse([$expr]);
		return $visitor->found;
	}
}
