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
use pocketmine\network\mcpe\protocol\SubChunkRequestPacket;
use pocketmine\network\mcpe\protocol\types\SubChunkPositionOffset;

/**
 * @phpstan-extends PacketLayout<SubChunkRequestPacket>
 */
#[DescribesPacket(SubChunkRequestPacket::class, id: SubChunkRequestPacket::NETWORK_ID)]
class SubChunkRequestLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->dimension = $d->signedVarInt($p->dimension ?? null);
		$p->basePosition = $d->object($p->basePosition ?? null, $d->getLayouts()->subChunkPositionVarInts);
		$p->entries = $d->list($p->entries ?? null, static fn(PacketDescriber $d, ?SubChunkPositionOffset $offset) : SubChunkPositionOffset => $d->object($offset, $d->getLayouts()->subChunkPositionOffset), static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count), PHP_INT_MAX, 3);
	}
}
