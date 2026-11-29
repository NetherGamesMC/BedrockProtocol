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

final class BiomeOverworldGenRulesData{

	/**
	 *  * @param BiomeWeightedData[] $hillTransformations
	 * @phpstan-param list<BiomeWeightedData> $hillTransformations
	 * @param BiomeWeightedData[] $mutateTransformations
	 * @phpstan-param list<BiomeWeightedData> $mutateTransformations
	 * @param BiomeWeightedData[] $riverTransformations
	 * @phpstan-param list<BiomeWeightedData> $riverTransformations
	 * @param BiomeWeightedData[] $shoreTransformations
	 * @phpstan-param list<BiomeWeightedData> $shoreTransformations
	 * @param BiomeConditionalTransformationData[] $preHillsEdges
	 * @phpstan-param list<BiomeConditionalTransformationData> $preHillsEdges
	 * @param BiomeConditionalTransformationData[] $postShoreEdges
	 * @phpstan-param list<BiomeConditionalTransformationData> $postShoreEdges
	 * @param BiomeWeightedTemperatureData[] $climates
	 * @phpstan-param list<BiomeWeightedTemperatureData> $climates
	 */
	public function __construct(
		private array $hillTransformations,
		private array $mutateTransformations,
		private array $riverTransformations,
		private array $shoreTransformations,
		private array $preHillsEdges,
		private array $postShoreEdges,
		private array $climates,
	){}

	/**
	 * @return BiomeWeightedData[]
	 * @phpstan-return list<BiomeWeightedData>
	 */
	public function getHillTransformations() : array{ return $this->hillTransformations; }

	/**
	 * @return BiomeWeightedData[]
	 * @phpstan-return list<BiomeWeightedData>
	 */
	public function getMutateTransformations() : array{ return $this->mutateTransformations; }

	/**
	 * @return BiomeWeightedData[]
	 * @phpstan-return list<BiomeWeightedData>
	 */
	public function getRiverTransformations() : array{ return $this->riverTransformations; }

	/**
	 * @return BiomeWeightedData[]
	 * @phpstan-return list<BiomeWeightedData>
	 */
	public function getShoreTransformations() : array{ return $this->shoreTransformations; }

	/**
	 * @return BiomeConditionalTransformationData[]
	 * @phpstan-return list<BiomeConditionalTransformationData>
	 */
	public function getPreHillsEdges() : array{ return $this->preHillsEdges; }

	/**
	 * @return BiomeConditionalTransformationData[]
	 * @phpstan-return list<BiomeConditionalTransformationData>
	 */
	public function getPostShoreEdges() : array{ return $this->postShoreEdges; }

	/**
	 * @return BiomeWeightedTemperatureData[]
	 * @phpstan-return list<BiomeWeightedTemperatureData>
	 */
	public function getClimates() : array{ return $this->climates; }
}
