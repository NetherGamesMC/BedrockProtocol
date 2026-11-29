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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\UpdateSubChunkBlocksPacketEntry;
use pocketmine\network\mcpe\protocol\UpdateSubChunkBlocksPacket;

/**
 * @phpstan-extends PacketLayout<UpdateSubChunkBlocksPacket>
 */
#[DescribesPacket(UpdateSubChunkBlocksPacket::class, id: UpdateSubChunkBlocksPacket::NETWORK_ID)]
class UpdateSubChunkBlocksLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->baseBlockPosition = $this->describeBasePosition($d, $p->baseBlockPosition ?? null);
		$p->layer0Updates = $d->list($p->layer0Updates ?? null, static fn(PacketDescriber $d, ?UpdateSubChunkBlocksPacketEntry $update) : UpdateSubChunkBlocksPacketEntry => $d->object($update, $d->getLayouts()->updateSubChunkBlocksPacketEntry));
		$p->layer1Updates = $d->list($p->layer1Updates ?? null, static fn(PacketDescriber $d, ?UpdateSubChunkBlocksPacketEntry $update) : UpdateSubChunkBlocksPacketEntry => $d->object($update, $d->getLayouts()->updateSubChunkBlocksPacketEntry));
	}

	protected function describeBasePosition(PacketDescriber $d, ?BlockPosition $position) : BlockPosition{
		return $d->blockPosition($position, false);
	}
}
