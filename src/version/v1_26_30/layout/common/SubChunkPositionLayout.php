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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\SubChunkPosition;

/**
 * @phpstan-extends TypeLayout<SubChunkPosition>
 */
class SubChunkPositionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : SubChunkPosition{
		return new SubChunkPosition($d->signedIntLE($source->getX()), $d->signedIntLE($source->getY()), $d->signedIntLE($source->getZ()));
	}

	protected function createBlank() : SubChunkPosition{
		return new SubChunkPosition(0, 0, 0);
	}
}
