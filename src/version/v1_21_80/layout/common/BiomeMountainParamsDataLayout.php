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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMountainParamsData;

/**
 * @phpstan-extends TypeLayout<BiomeMountainParamsData>
 */
class BiomeMountainParamsDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeMountainParamsData{
		$steepBlock = $d->unsignedIntLE($source->getSteepBlock());
		$northSlopes = $d->bool($source->hasNorthSlopes());
		$southSlopes = $d->bool($source->hasSouthSlopes());
		$westSlopes = $d->bool($source->hasWestSlopes());
		$eastSlopes = $d->bool($source->hasEastSlopes());
		$topSlideEnabled = $d->bool($source->hasTopSlideEnabled());

		return new BiomeMountainParamsData($steepBlock, $northSlopes, $southSlopes, $westSlopes, $eastSlopes, $topSlideEnabled);
	}

	protected function createBlank() : BiomeMountainParamsData{
		return new BiomeMountainParamsData(0, false, false, false, false, false);
	}
}
