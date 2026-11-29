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
use PhpParser\Node\Expr\BinaryOp\Coalesce;
use PhpParser\NodeVisitorAbstract;
use PhpParser\PrettyPrinter\Standard;

final class FieldUseVisitor extends NodeVisitorAbstract{

	public bool $hasCoalesce = false;
	public bool $hasBare = false;

	public function __construct(
		private readonly Standard $printer,
		private readonly string $fieldCode
	){}

	public function enterNode(Node $node) : null{
		if($node instanceof Coalesce && $this->printer->prettyPrintExpr($node->left) === $this->fieldCode){
			$this->hasCoalesce = true;
		}elseif($node instanceof Node\Expr\PropertyFetch && $this->printer->prettyPrintExpr($node) === $this->fieldCode){
			$this->hasBare = true;
		}
		return null;
	}
}
