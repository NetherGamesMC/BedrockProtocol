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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\MapDecoration;

/**
 * @phpstan-extends TypeLayout<MapDecoration>
 */
class MapDecorationLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : MapDecoration{
		$icon = $d->unsignedByte($source->getIcon());
		$rotation = $d->unsignedByte($source->getRotation());
		$xOffset = $d->unsignedByte($source->getXOffset());
		$yOffset = $d->unsignedByte($source->getYOffset());
		$label = $d->string($source->getLabel());
		$color = $d->colorRgbaFlippedVarInt($source->getColor());

		return new MapDecoration($icon, $rotation, $xOffset, $yOffset, $label, $color);
	}

	protected function createBlank() : MapDecoration{
		return new MapDecoration(0, 0, 0, 0, '', new Color(0, 0, 0, 0));
	}
}
