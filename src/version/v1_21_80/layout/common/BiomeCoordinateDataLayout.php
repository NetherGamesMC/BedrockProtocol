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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeCoordinateData;

/**
 * @phpstan-extends TypeLayout<BiomeCoordinateData>
 */
class BiomeCoordinateDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeCoordinateData{
		$minValueType = $d->signedVarInt($source->getMinValueType());
		$minValue = $d->signedShortLE($source->getMinValue());
		$maxValueType = $d->signedVarInt($source->getMaxValueType());
		$maxValue = $d->signedShortLE($source->getMaxValue());
		$gridOffset = $d->unsignedIntLE($source->getGridOffset());
		$gridStepSize = $d->unsignedIntLE($source->getGridStepSize());
		$distribution = $d->signedVarInt($source->getDistribution());

		return new BiomeCoordinateData($minValueType, $minValue, $maxValueType, $maxValue, $gridOffset, $gridStepSize, $distribution);
	}

	protected function createBlank() : BiomeCoordinateData{
		return new BiomeCoordinateData(0, 0, 0, 0, 0, 0, 0);
	}
}
