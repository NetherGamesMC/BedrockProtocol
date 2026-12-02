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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMultinoiseGenRulesData;

/**
 * @phpstan-extends TypeLayout<BiomeMultinoiseGenRulesData>
 */
class BiomeMultinoiseGenRulesDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeMultinoiseGenRulesData{
		$temperature = $d->floatLE($source->getTemperature());
		$humidity = $d->floatLE($source->getHumidity());
		$altitude = $d->floatLE($source->getAltitude());
		$weirdness = $d->floatLE($source->getWeirdness());
		$weight = $d->floatLE($source->getWeight());

		return new BiomeMultinoiseGenRulesData($temperature, $humidity, $altitude, $weirdness, $weight);
	}

	protected function createBlank() : BiomeMultinoiseGenRulesData{
		return new BiomeMultinoiseGenRulesData(0.0, 0.0, 0.0, 0.0, 0.0);
	}
}
