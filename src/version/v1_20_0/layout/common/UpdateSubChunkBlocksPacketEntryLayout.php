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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\UpdateSubChunkBlocksPacketEntry;

/**
 * @phpstan-extends TypeLayout<UpdateSubChunkBlocksPacketEntry>
 */
class UpdateSubChunkBlocksPacketEntryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : UpdateSubChunkBlocksPacketEntry{
		$blockPosition = $this->describePosition($d, $source->getBlockPosition());
		$blockRuntimeId = $d->unsignedVarInt($source->getBlockRuntimeId());
		$flags = $d->unsignedVarInt($source->getFlags());
		$syncedUpdateActorUniqueId = $d->unsignedVarLong($source->getSyncedUpdateActorUniqueId());
		$syncedUpdateType = $d->unsignedVarInt($source->getSyncedUpdateType());

		return new UpdateSubChunkBlocksPacketEntry($blockPosition, $blockRuntimeId, $flags, $syncedUpdateActorUniqueId, $syncedUpdateType);
	}

	protected function describePosition(PacketDescriber $d, BlockPosition $position) : BlockPosition{
		return $d->blockPosition($position, false);
	}

	protected function createBlank() : UpdateSubChunkBlocksPacketEntry{
		return new UpdateSubChunkBlocksPacketEntry(new BlockPosition(0, 0, 0), 0, 0, 0, 0);
	}
}
