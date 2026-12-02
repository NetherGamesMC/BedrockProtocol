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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeCappedSurfaceData;

/**
 * @phpstan-extends TypeLayout<BiomeCappedSurfaceData>
 */
class BiomeCappedSurfaceDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeCappedSurfaceData{
		$floorBlocks = $d->list($source->getFloorBlocks(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedIntLE($v));
		$ceilingBlocks = $d->list($source->getCeilingBlocks(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedIntLE($v));
		$seaBlock = $d->optional($source->getSeaBlock(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedIntLE($v));
		$foundationBlock = $d->optional($source->getFoundationBlock(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedIntLE($v));
		$beachBlock = $d->optional($source->getBeachBlock(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedIntLE($v));

		return new BiomeCappedSurfaceData($floorBlocks, $ceilingBlocks, $seaBlock, $foundationBlock, $beachBlock);
	}

	protected function createBlank() : BiomeCappedSurfaceData{
		return new BiomeCappedSurfaceData([], [], null, null, null);
	}
}
