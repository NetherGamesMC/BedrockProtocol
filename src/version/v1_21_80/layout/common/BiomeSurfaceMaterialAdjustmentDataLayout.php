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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeElementData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceMaterialAdjustmentData;

/**
 * @phpstan-extends TypeLayout<BiomeSurfaceMaterialAdjustmentData>
 */
class BiomeSurfaceMaterialAdjustmentDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeSurfaceMaterialAdjustmentData{
		$adjustments = $d->list($source->getAdjustments(), static fn(PacketDescriber $d, ?BiomeElementData $v) : BiomeElementData => $d->object($v, $d->getLayouts()->biomeElementData));

		return new BiomeSurfaceMaterialAdjustmentData($adjustments);
	}

	protected function createBlank() : BiomeSurfaceMaterialAdjustmentData{
		return new BiomeSurfaceMaterialAdjustmentData([]);
	}
}
