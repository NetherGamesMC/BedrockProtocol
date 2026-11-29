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
use pocketmine\network\mcpe\protocol\types\MapInfoRequestPacketClientPixel;
use function intdiv;

/**
 * @phpstan-extends TypeLayout<MapInfoRequestPacketClientPixel>
 */
class MapInfoRequestPacketClientPixelLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : MapInfoRequestPacketClientPixel{
		$color = $d->mapped(
			$source->getColor(),
			static fn(PacketDescriber $d, ?int $rgba) : int => $d->unsignedIntLE($rgba),
			static fn(int $rgba) : Color => Color::fromRGBA($rgba),
			static fn(Color $color) : int => $color->toRGBA()
		);
		$index = $d->unsignedShortLE($source->getX() + $source->getY() * MapInfoRequestPacketClientPixel::Y_INDEX_MULTIPLIER);
		return new MapInfoRequestPacketClientPixel($color, $index % MapInfoRequestPacketClientPixel::Y_INDEX_MULTIPLIER, intdiv($index, MapInfoRequestPacketClientPixel::Y_INDEX_MULTIPLIER));
	}

	protected function createBlank() : MapInfoRequestPacketClientPixel{
		return new MapInfoRequestPacketClientPixel(new Color(0, 0, 0, 0), 0, 0);
	}
}
