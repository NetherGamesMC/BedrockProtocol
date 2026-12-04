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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\AttributeValueFloat;

/**
 * @phpstan-extends TypeLayout<AttributeValueFloat>
 */
class AttributeValueFloatLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeValueFloat{
		$value = $d->floatLE($source->getValue());
		$operation = $d->string($source->getOperation());
		$constraintMin = $d->optional($source->getConstraintMin(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$constraintMax = $d->optional($source->getConstraintMax(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));

		return new AttributeValueFloat($value, $operation, $constraintMin, $constraintMax);
	}

	protected function createBlank() : AttributeValueFloat{
		return new AttributeValueFloat(0.0, '');
	}
}
