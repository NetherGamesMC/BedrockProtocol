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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\entity\AttributeModifier;

/**
 * @phpstan-extends TypeLayout<AttributeModifier>
 */
class AttributeModifierLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeModifier{
		$id = $d->string($source->getId());
		$name = $d->string($source->getName());
		$amount = $d->floatLE($source->getAmount());
		$operation = $d->signedIntLE($source->getOperation());
		$operand = $d->signedIntLE($source->getOperand());
		$serializable = $d->bool($source->isSerializable());

		return new AttributeModifier($id, $name, $amount, $operation, $operand, $serializable);
	}

	protected function createBlank() : AttributeModifier{
		return new AttributeModifier('', '', 0.0, 0, 0, false);
	}
}
