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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\MapInfoRequestPacket;
use pocketmine\network\mcpe\protocol\Packet;
use function count;

/**
 * @phpstan-extends PacketLayout<MapInfoRequestPacket>
 */
#[DescribesPacket(MapInfoRequestPacket::class, id: 0x3c)]
final class MapInfoRequestLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mapId = $d->signedLongBE($p->mapId ?? null);
		if(count($p->clientPixels) > 0){
			throw new InvalidPacketDataException("The pixels the client has cannot be sent in this protocol");
		}
	}
}
