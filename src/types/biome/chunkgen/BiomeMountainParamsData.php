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

final class BiomeMountainParamsData{

	public function __construct(
		private int $steepBlock,
		private bool $northSlopes,
		private bool $southSlopes,
		private bool $westSlopes,
		private bool $eastSlopes,
		private bool $topSlideEnabled,
	){}

	public function getSteepBlock() : int{ return $this->steepBlock; }

	public function hasNorthSlopes() : bool{ return $this->northSlopes; }

	public function hasSouthSlopes() : bool{ return $this->southSlopes; }

	public function hasWestSlopes() : bool{ return $this->westSlopes; }

	public function hasEastSlopes() : bool{ return $this->eastSlopes; }

	public function hasTopSlideEnabled() : bool{ return $this->topSlideEnabled; }
}
