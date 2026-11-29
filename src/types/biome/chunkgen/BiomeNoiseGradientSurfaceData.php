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

final class BiomeNoiseGradientSurfaceData{

	/**
	 *  * @param int[] $nonReplaceableBlocks
	 * @phpstan-param list<int> $nonReplaceableBlocks
	 * @param BiomeNoiseBlockSpecifier[] $gradientBlocks
	 * @phpstan-param list<BiomeNoiseBlockSpecifier> $gradientBlocks
	 * @param float[] $amplitudes
	 * @phpstan-param list<float> $amplitudes
	 */
	public function __construct(
		private array $nonReplaceableBlocks,
		private array $gradientBlocks,
		private string $noiseSeed,
		private int $firstOctave,
		private array $amplitudes
	){}

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getNonReplaceableBlocks() : array{ return $this->nonReplaceableBlocks; }

	/**
	 * @return BiomeNoiseBlockSpecifier[]
	 * @phpstan-return list<BiomeNoiseBlockSpecifier>
	 */
	public function getGradientBlocks() : array{ return $this->gradientBlocks; }

	public function getNoiseSeed() : string{ return $this->noiseSeed; }

	public function getFirstOctave() : int{ return $this->firstOctave; }

	/**
	 * @return float[]
	 * @phpstan-return list<float>
	 */
	public function getAmplitudes() : array{ return $this->amplitudes; }
}
