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
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ResourcePackClientResponsePacket;
use pocketmine\network\mcpe\protocol\types\ResourcePackClientResponseStatus;

/**
 * @phpstan-extends PacketLayout<ResourcePackClientResponsePacket>
 */
#[DescribesPacket(ResourcePackClientResponsePacket::class)]
class ResourcePackClientResponseLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->status = ResourcePackClientResponseStatus::fromOrdinal($d->unsignedVarInt(($p->status ?? null)?->toOrdinal()));
		$innerType = $d->string($p->status->value);
		if($innerType !== $p->status->value){
			throw new InvalidPacketDataException("Unexpected inner type $innerType for resource pack client response status {$p->status->name}, expected {$p->status->value}");
		}
		if($p->status === ResourcePackClientResponseStatus::SEND_PACKS){
			$p->packIds = $d->list($p->packIds, static fn(PacketDescriber $d, ?string $id) : string => $d->string($id));
		}
	}
}
