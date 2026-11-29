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

final class BiomeElementData{

	public function __construct(
		private float $noiseFrequencyScale,
		private float $noiseLowerBound,
		private float $noiseUpperBound,
		private int $heightMinType,
		private int $heightMin,
		private int $heightMaxType,
		private int $heightMax,
		private BiomeSurfaceMaterialData $surfaceMaterial,
	){}

	public function getNoiseFrequencyScale() : float{ return $this->noiseFrequencyScale; }

	public function getNoiseLowerBound() : float{ return $this->noiseLowerBound; }

	public function getNoiseUpperBound() : float{ return $this->noiseUpperBound; }

	public function getHeightMinType() : int{ return $this->heightMinType; }

	public function getHeightMin() : int{ return $this->heightMin; }

	public function getHeightMaxType() : int{ return $this->heightMaxType; }

	public function getHeightMax() : int{ return $this->heightMax; }

	public function getSurfaceMaterial() : BiomeSurfaceMaterialData{ return $this->surfaceMaterial; }
}
