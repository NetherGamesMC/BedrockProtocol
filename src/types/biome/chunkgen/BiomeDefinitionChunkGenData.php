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

namespace pocketmine\network\mcpe\protocol\types\biome\chunkgen;

final class BiomeDefinitionChunkGenData{

	/**
	 *  * @param BiomeReplacementData[] $replacementsData
	 * @phpstan-param list<BiomeReplacementData> $replacementsData
	 */
	public function __construct(
		private ?BiomeClimateData $climate,
		private ?BiomeConsolidatedFeaturesData $consolidatedFeatures,
		private ?BiomeMountainParamsData $mountainParams,
		private ?BiomeSurfaceMaterialAdjustmentData $surfaceMaterialAdjustment,
		private ?BiomeOverworldGenRulesData $overworldGenRules,
		private ?BiomeMultinoiseGenRulesData $multinoiseGenRules,
		private ?BiomeLegacyWorldGenRulesData $legacyWorldGenRules,
		private ?array $replacementsData,
		private ?int $villageType,
		private ?BiomeSurfaceBuilderData $surfaceBuilderData,
		private ?BiomeSurfaceBuilderData $subSurfaceBuilderData
	){}

	public function getClimate() : ?BiomeClimateData{ return $this->climate; }

	public function getConsolidatedFeatures() : ?BiomeConsolidatedFeaturesData{ return $this->consolidatedFeatures; }

	public function getMountainParams() : ?BiomeMountainParamsData{ return $this->mountainParams; }

	public function getSurfaceMaterialAdjustment() : ?BiomeSurfaceMaterialAdjustmentData{ return $this->surfaceMaterialAdjustment; }

	public function getOverworldGenRules() : ?BiomeOverworldGenRulesData{ return $this->overworldGenRules; }

	public function getMultinoiseGenRules() : ?BiomeMultinoiseGenRulesData{ return $this->multinoiseGenRules; }

	public function getLegacyWorldGenRules() : ?BiomeLegacyWorldGenRulesData{ return $this->legacyWorldGenRules; }

	/**
	 * @return BiomeReplacementData[]|null
	 * @phpstan-return list<BiomeReplacementData>|null
	 */
	public function getReplacementsData() : ?array{ return $this->replacementsData; }

	public function getVillageType() : ?int{ return $this->villageType; }

	public function getSurfaceBuilderData() : ?BiomeSurfaceBuilderData{ return $this->surfaceBuilderData; }

	public function getSubSurfaceBuilderData() : ?BiomeSurfaceBuilderData{ return $this->subSurfaceBuilderData; }
}
