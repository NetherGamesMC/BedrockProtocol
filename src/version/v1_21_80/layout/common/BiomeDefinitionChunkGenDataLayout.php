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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeClimateData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeConsolidatedFeaturesData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeDefinitionChunkGenData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeLegacyWorldGenRulesData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMesaSurfaceData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMountainParamsData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMultinoiseGenRulesData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeOverworldGenRulesData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceBuilderData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceMaterialAdjustmentData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceMaterialData;

/**
 * @phpstan-extends TypeLayout<BiomeDefinitionChunkGenData>
 */
class BiomeDefinitionChunkGenDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeDefinitionChunkGenData{
		$climate = $d->optional($source->getClimate(), static fn(PacketDescriber $d, ?BiomeClimateData $v) : BiomeClimateData => $d->object($v, $d->getLayouts()->biomeClimateData));
		$consolidatedFeatures = $d->optional($source->getConsolidatedFeatures(), static fn(PacketDescriber $d, ?BiomeConsolidatedFeaturesData $v) : BiomeConsolidatedFeaturesData => $d->object($v, $d->getLayouts()->biomeConsolidatedFeaturesData));
		$mountainParams = $d->optional($source->getMountainParams(), static fn(PacketDescriber $d, ?BiomeMountainParamsData $v) : BiomeMountainParamsData => $d->object($v, $d->getLayouts()->biomeMountainParamsData));
		$surfaceMaterialAdjustment = $d->optional($source->getSurfaceMaterialAdjustment(), static fn(PacketDescriber $d, ?BiomeSurfaceMaterialAdjustmentData $v) : BiomeSurfaceMaterialAdjustmentData => $d->object($v, $d->getLayouts()->biomeSurfaceMaterialAdjustmentData));
		$surfaceBuilderData = $this->describeSurfaceBuilder($d, $source->getSurfaceBuilderData());
		$overworldGenRules = $d->optional($source->getOverworldGenRules(), static fn(PacketDescriber $d, ?BiomeOverworldGenRulesData $v) : BiomeOverworldGenRulesData => $d->object($v, $d->getLayouts()->biomeOverworldGenRulesData));
		$multinoiseGenRules = $d->optional($source->getMultinoiseGenRules(), static fn(PacketDescriber $d, ?BiomeMultinoiseGenRulesData $v) : BiomeMultinoiseGenRulesData => $d->object($v, $d->getLayouts()->biomeMultinoiseGenRulesData));
		$legacyWorldGenRules = $d->optional($source->getLegacyWorldGenRules(), static fn(PacketDescriber $d, ?BiomeLegacyWorldGenRulesData $v) : BiomeLegacyWorldGenRulesData => $d->object($v, $d->getLayouts()->biomeLegacyWorldGenRulesData));

		return new BiomeDefinitionChunkGenData($climate, $consolidatedFeatures, $mountainParams, $surfaceMaterialAdjustment, $overworldGenRules, $multinoiseGenRules, $legacyWorldGenRules, null, null, $surfaceBuilderData, null);
	}

	protected function describeSurfaceBuilder(PacketDescriber $d, ?BiomeSurfaceBuilderData $surface) : BiomeSurfaceBuilderData{
		$surfaceMaterial = $d->optional($surface?->getSurfaceMaterial(), static fn(PacketDescriber $d, ?BiomeSurfaceMaterialData $v) : BiomeSurfaceMaterialData => $d->object($v, $d->getLayouts()->biomeSurfaceMaterialData));
		$defaultOverworldSurface = $d->bool($surface?->hasDefaultOverworldSurface() ?? false);
		$swampSurface = $d->bool($surface?->hasSwampSurface() ?? false);
		$frozenOceanSurface = $d->bool($surface?->hasFrozenOceanSurface() ?? false);
		$theEndSurface = $d->bool($surface?->hasTheEndSurface() ?? false);
		$mesaSurface = $d->optional($surface?->getMesaSurface(), static fn(PacketDescriber $d, ?BiomeMesaSurfaceData $v) : BiomeMesaSurfaceData => $d->object($v, $d->getLayouts()->biomeMesaSurfaceData));
		$cappedSurface = $d->optional($surface?->getCappedSurface(), static fn(PacketDescriber $d, ?BiomeCappedSurfaceData $v) : BiomeCappedSurfaceData => $d->object($v, $d->getLayouts()->biomeCappedSurfaceData));

		return new BiomeSurfaceBuilderData($surfaceMaterial, $defaultOverworldSurface, $swampSurface, $frozenOceanSurface, $theEndSurface, $mesaSurface, $cappedSurface, null);
	}

	protected function createBlank() : BiomeDefinitionChunkGenData{
		return new BiomeDefinitionChunkGenData(null, null, null, null, null, null, null, null, null, null, null);
	}
}
