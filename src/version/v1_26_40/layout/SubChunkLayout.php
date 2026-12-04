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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\SubChunkPacket;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketEntry;
use pocketmine\network\mcpe\protocol\version\v1_21_90\layout\SubChunkLayout as Previous;

#[DescribesPacket(SubChunkPacket::class)]
class SubChunkLayout extends Previous{

	protected function describePosition(PacketDescriber $d, SubChunkPacket $p) : void{
		$p->baseSubChunkPosition = $d->object($p->baseSubChunkPosition ?? null, $d->getLayouts()->subChunkPosition);
	}

	protected function describeEntries(PacketDescriber $d, SubChunkPacket $p) : void{
		$p->entries = $d->list($p->entries ?? null, static fn(PacketDescriber $d, ?SubChunkPacketEntry $entry) : SubChunkPacketEntry => $d->object($entry, $d->getLayouts()->subChunkPacketEntry));
	}
}
