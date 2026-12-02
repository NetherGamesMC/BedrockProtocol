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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceMaterialData;

/**
 * @phpstan-extends TypeLayout<BiomeElementData>
 */
class BiomeElementDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeElementData{
		$noiseFrequencyScale = $d->floatLE($source->getNoiseFrequencyScale());
		$noiseLowerBound = $d->floatLE($source->getNoiseLowerBound());
		$noiseUpperBound = $d->floatLE($source->getNoiseUpperBound());
		$heightMinType = $d->signedVarInt($source->getHeightMinType());
		$heightMin = $d->signedShortLE($source->getHeightMin());
		$heightMaxType = $d->signedVarInt($source->getHeightMaxType());
		$heightMax = $d->signedShortLE($source->getHeightMax());
		$surfaceMaterial = $d->object($source->getSurfaceMaterial(), $d->getLayouts()->biomeSurfaceMaterialData);

		return new BiomeElementData($noiseFrequencyScale, $noiseLowerBound, $noiseUpperBound, $heightMinType, $heightMin, $heightMaxType, $heightMax, $surfaceMaterial);
	}

	protected function createBlank() : BiomeElementData{
		return new BiomeElementData(0.0, 0.0, 0.0, 0, 0, 0, 0, new BiomeSurfaceMaterialData(0, 0, 0, 0, 0, 0));
	}
}
