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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMesaSurfaceData;

/**
 * @phpstan-extends TypeLayout<BiomeMesaSurfaceData>
 */
class BiomeMesaSurfaceDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeMesaSurfaceData{
		$clayMaterial = $d->unsignedIntLE($source->getClayMaterial());
		$hardClayMaterial = $d->unsignedIntLE($source->getHardClayMaterial());
		$brycePillars = $d->bool($source->hasBrycePillars());
		$forest = $d->bool($source->hasForest());

		return new BiomeMesaSurfaceData($clayMaterial, $hardClayMaterial, $brycePillars, $forest);
	}

	protected function createBlank() : BiomeMesaSurfaceData{
		return new BiomeMesaSurfaceData(0, 0, false, false);
	}
}
