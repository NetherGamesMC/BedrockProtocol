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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeConditionalTransformationData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeWeightedData;

/**
 * @phpstan-extends TypeLayout<BiomeConditionalTransformationData>
 */
class BiomeConditionalTransformationDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeConditionalTransformationData{
		$weightedBiomes = $d->list($source->getWeightedBiomes(), static fn(PacketDescriber $d, ?BiomeWeightedData $v) : BiomeWeightedData => $d->object($v, $d->getLayouts()->biomeWeightedData));
		$conditionJSON = $d->signedShortLE($source->getConditionJSON());
		$minPassingNeighbors = $d->unsignedIntLE($source->getMinPassingNeighbors());

		return new BiomeConditionalTransformationData($weightedBiomes, $conditionJSON, $minPassingNeighbors);
	}

	protected function createBlank() : BiomeConditionalTransformationData{
		return new BiomeConditionalTransformationData([], 0, 0);
	}
}
