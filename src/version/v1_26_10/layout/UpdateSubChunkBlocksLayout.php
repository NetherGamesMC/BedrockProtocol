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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\UpdateSubChunkBlocksPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\UpdateSubChunkBlocksLayout as Previous;

#[DescribesPacket(UpdateSubChunkBlocksPacket::class)]
class UpdateSubChunkBlocksLayout extends Previous{
	protected function describeBasePosition(PacketDescriber $d, ?BlockPosition $position) : BlockPosition{
		return $d->blockPosition($position, true);
	}
}
