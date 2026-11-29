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

final class BiomeCappedSurfaceData{

	/**
	 *  * @param int[] $floorBlocks
	 * @phpstan-param list<int> $floorBlocks
	 * @param int[] $ceilingBlocks
	 * @phpstan-param list<int> $ceilingBlocks
	 */
	public function __construct(
		private array $floorBlocks,
		private array $ceilingBlocks,
		private ?int $seaBlock,
		private ?int $foundationBlock,
		private ?int $beachBlock,
	){}

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getFloorBlocks() : array{ return $this->floorBlocks; }

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getCeilingBlocks() : array{ return $this->ceilingBlocks; }

	public function getSeaBlock() : ?int{ return $this->seaBlock; }

	public function getFoundationBlock() : ?int{ return $this->foundationBlock; }

	public function getBeachBlock() : ?int{ return $this->beachBlock; }
}
