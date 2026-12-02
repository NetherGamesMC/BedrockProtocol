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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeClimateData;

/**
 * @phpstan-extends TypeLayout<BiomeClimateData>
 */
class BiomeClimateDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeClimateData{
		$temperature = $d->floatLE($source->getTemperature());
		$downfall = $d->floatLE($source->getDownfall());
		$redSporeDensity = $d->floatLE($source->getRedSporeDensity());
		$blueSporeDensity = $d->floatLE($source->getBlueSporeDensity());
		$ashDensity = $d->floatLE($source->getAshDensity());
		$whiteAshDensity = $d->floatLE($source->getWhiteAshDensity());
		$snowAccumulationMin = $d->floatLE($source->getSnowAccumulationMin());
		$snowAccumulationMax = $d->floatLE($source->getSnowAccumulationMax());

		return new BiomeClimateData($temperature, $downfall, $redSporeDensity, $blueSporeDensity, $ashDensity, $whiteAshDensity, $snowAccumulationMin, $snowAccumulationMax);
	}

	protected function createBlank() : BiomeClimateData{
		return new BiomeClimateData(0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0);
	}
}
