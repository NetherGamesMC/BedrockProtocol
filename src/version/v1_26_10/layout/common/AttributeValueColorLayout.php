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
use pocketmine\network\mcpe\protocol\types\AttributeValueColor;
use pocketmine\network\mcpe\protocol\types\AttributeValueColorString;

/**
 * @phpstan-extends TypeLayout<AttributeValueColor>
 */
class AttributeValueColorLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeValueColor{
		$value = $d->variant($source->getValue(), $d->getLayouts()->attributeValueColorValue);
		$operation = $d->string($source->getOperation());

		return new AttributeValueColor($value, $operation);
	}

	protected function createBlank() : AttributeValueColor{
		return new AttributeValueColor(new AttributeValueColorString(''), '');
	}
}
