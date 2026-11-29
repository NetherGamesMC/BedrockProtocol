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
use pocketmine\network\mcpe\protocol\MapInfoRequestPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\MapImage;
use pocketmine\network\mcpe\protocol\types\MapInfoRequestPacketClientPixel;

/**
 * @phpstan-extends PacketLayout<MapInfoRequestPacket>
 */
#[DescribesPacket(MapInfoRequestPacket::class, id: MapInfoRequestPacket::NETWORK_ID)]
class MapInfoRequestLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mapId = $d->actorUniqueId($p->mapId ?? null);
		$p->clientPixels = $d->list(
			$p->clientPixels,
			static fn(PacketDescriber $d, ?MapInfoRequestPacketClientPixel $item) : MapInfoRequestPacketClientPixel => $d->object($item, $d->getLayouts()->mapInfoRequestPacketClientPixel),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			MapImage::MAX_HEIGHT * MapImage::MAX_WIDTH,
			6
		);
	}
}
