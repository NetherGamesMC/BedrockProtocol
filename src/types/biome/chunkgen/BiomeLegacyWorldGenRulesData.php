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

final class BiomeLegacyWorldGenRulesData{

	/**
	 *  * @param BiomeConditionalTransformationData[] $legacyPreHills
	 * @phpstan-param list<BiomeConditionalTransformationData> $legacyPreHills
	 */
	public function __construct(
		private array $legacyPreHills,
	){}

	/**
	 * @return BiomeConditionalTransformationData[]
	 * @phpstan-return list<BiomeConditionalTransformationData>
	 */
	public function getLegacyPreHills() : array{ return $this->legacyPreHills; }
}
