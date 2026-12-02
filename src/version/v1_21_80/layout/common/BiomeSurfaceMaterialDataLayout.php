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

namespace pocketmine\network\mcpe\protocol\version\v1_21_80\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceMaterialData;

/**
 * @phpstan-extends TypeLayout<BiomeSurfaceMaterialData>
 */
class BiomeSurfaceMaterialDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeSurfaceMaterialData{
		$topBlock = $d->unsignedIntLE($source->getTopBlock());
		$midBlock = $d->unsignedIntLE($source->getMidBlock());
		$seaFloorBlock = $d->unsignedIntLE($source->getSeaFloorBlock());
		$foundationBlock = $d->unsignedIntLE($source->getFoundationBlock());
		$seaBlock = $d->unsignedIntLE($source->getSeaBlock());
		$seaFloorDepth = $d->signedIntLE($source->getSeaFloorDepth());

		return new BiomeSurfaceMaterialData($topBlock, $midBlock, $seaFloorBlock, $foundationBlock, $seaBlock, $seaFloorDepth);
	}

	protected function createBlank() : BiomeSurfaceMaterialData{
		return new BiomeSurfaceMaterialData(0, 0, 0, 0, 0, 0);
	}
}
