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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\AttributeValueColorArray;

/**
 * @phpstan-extends TypeLayout<AttributeValueColorArray>
 */
class AttributeValueColorArrayLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeValueColorArray{
		$color = $source->getValue();
		$r = $d->unsignedIntLE($color->getR());
		$g = $d->unsignedIntLE($color->getG());
		$b = $d->unsignedIntLE($color->getB());
		$a = $d->unsignedIntLE($color->getA());

		return new AttributeValueColorArray(new Color($r, $g, $b, $a));
	}

	protected function createBlank() : AttributeValueColorArray{
		return new AttributeValueColorArray(new Color(0, 0, 0, 0));
	}
}
