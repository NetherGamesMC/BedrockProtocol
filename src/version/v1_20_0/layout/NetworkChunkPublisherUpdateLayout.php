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
use pocketmine\network\mcpe\protocol\NetworkChunkPublisherUpdatePacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\ChunkPosition;

/**
 * @phpstan-extends PacketLayout<NetworkChunkPublisherUpdatePacket>
 */
#[DescribesPacket(NetworkChunkPublisherUpdatePacket::class, id: NetworkChunkPublisherUpdatePacket::NETWORK_ID)]
class NetworkChunkPublisherUpdateLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->blockPosition = $d->blockPosition($p->blockPosition ?? null);
		$p->radius = $d->unsignedVarInt($p->radius ?? null);
		$p->savedChunks = $d->list(
			$p->savedChunks,
			static fn(PacketDescriber $d, ?ChunkPosition $item) : ChunkPosition => $d->object($item, $d->getLayouts()->chunkPosition),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			NetworkChunkPublisherUpdatePacket::MAX_SAVED_CHUNKS, 2
		);
	}
}
