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
use PhpParser\Node\Expr\MethodCall;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use PHPStan\Analyser\Scope;
use PHPStan\Type\ObjectType;

final class DescriberCallVisitor extends NodeVisitorAbstract{

	public ?MethodCall $found = null;

	public function __construct(
		private readonly ObjectType $describer,
		private readonly Scope $scope
	){}

	public function enterNode(Node $node) : ?int{
		if($node instanceof Node\FunctionLike){
			return NodeTraverser::DONT_TRAVERSE_CHILDREN;
		}
		if($this->found === null && $node instanceof MethodCall && $this->describer->isSuperTypeOf($this->scope->getType($node->var))->yes()){
			$this->found = $node;
		}
		return null;
	}
}
