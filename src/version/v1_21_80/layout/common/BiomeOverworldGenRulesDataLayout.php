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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeOverworldGenRulesData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeWeightedData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeWeightedTemperatureData;

/**
 * @phpstan-extends TypeLayout<BiomeOverworldGenRulesData>
 */
class BiomeOverworldGenRulesDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeOverworldGenRulesData{
		$hillTransformations = $d->list($source->getHillTransformations(), static fn(PacketDescriber $d, ?BiomeWeightedData $v) : BiomeWeightedData => $d->object($v, $d->getLayouts()->biomeWeightedData));
		$mutateTransformations = $d->list($source->getMutateTransformations(), static fn(PacketDescriber $d, ?BiomeWeightedData $v) : BiomeWeightedData => $d->object($v, $d->getLayouts()->biomeWeightedData));
		$riverTransformations = $d->list($source->getRiverTransformations(), static fn(PacketDescriber $d, ?BiomeWeightedData $v) : BiomeWeightedData => $d->object($v, $d->getLayouts()->biomeWeightedData));
		$shoreTransformations = $d->list($source->getShoreTransformations(), static fn(PacketDescriber $d, ?BiomeWeightedData $v) : BiomeWeightedData => $d->object($v, $d->getLayouts()->biomeWeightedData));
		$preHillsEdges = $d->list($source->getPreHillsEdges(), static fn(PacketDescriber $d, ?BiomeConditionalTransformationData $v) : BiomeConditionalTransformationData => $d->object($v, $d->getLayouts()->biomeConditionalTransformationData));
		$postShoreEdges = $d->list($source->getPostShoreEdges(), static fn(PacketDescriber $d, ?BiomeConditionalTransformationData $v) : BiomeConditionalTransformationData => $d->object($v, $d->getLayouts()->biomeConditionalTransformationData));
		$climates = $d->list($source->getClimates(), static fn(PacketDescriber $d, ?BiomeWeightedTemperatureData $v) : BiomeWeightedTemperatureData => $d->object($v, $d->getLayouts()->biomeWeightedTemperatureData));

		return new BiomeOverworldGenRulesData($hillTransformations, $mutateTransformations, $riverTransformations, $shoreTransformations, $preHillsEdges, $postShoreEdges, $climates);
	}

	protected function createBlank() : BiomeOverworldGenRulesData{
		return new BiomeOverworldGenRulesData([], [], [], [], [], [], []);
	}
}
