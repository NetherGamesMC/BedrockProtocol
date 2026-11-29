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
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use function sprintf;
use function str_contains;

/**
 * @implements Rule<Assign>
 */
final class DescribedFieldWriteRule implements Rule{

	public function getNodeType() : string{
		return Assign::class;
	}

	public function processNode(Node $node, Scope $scope) : array{
		$target = $node->var;
		if(!$target instanceof Node\Expr\PropertyFetch || !$target->name instanceof Node\Identifier){
			return [];
		}
		$described = self::findDescribedClass($scope->getType($target->var));
		if($described === null){
			return [];
		}
		if(str_contains($scope->getFile(), '/tests/phpunit/') && !str_contains($scope->getFile(), '/phpstan/data/')){
			return [];
		}
		$context = $scope->getClassReflection();
		if($context !== null && (
			$context->is($described->getName()) ||
			$context->is(PacketLayout::class) ||
			$context->is(TypeLayout::class)
		)){
			return [];
		}
		return [
			RuleErrorBuilder::message(sprintf(
				'The field %s::$%s is written by its layout (use create() or the class itself instead).',
				$described->getName(),
				$target->name->toString()
			))->identifier('bedrockProtocol.describedFieldWrite')->build()
		];
	}

	private static function findDescribedClass(Type $type) : ?ClassReflection{
		foreach($type->getObjectClassReflections() as $reflection){
			for($class = $reflection; $class !== null; $class = $class->getParentClass()){
				if($class->getNativeReflection()->getAttributes(DescribedFields::class) !== []){
					return $reflection;
				}
			}
		}
		return null;
	}
}
