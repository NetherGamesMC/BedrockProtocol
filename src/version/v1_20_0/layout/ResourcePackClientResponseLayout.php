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
use pocketmine\network\mcpe\protocol\ResourcePackClientResponsePacket;
use pocketmine\network\mcpe\protocol\types\ResourcePackClientResponseStatus;

/**
 * @phpstan-extends PacketLayout<ResourcePackClientResponsePacket>
 */
#[DescribesPacket(ResourcePackClientResponsePacket::class, id: ResourcePackClientResponsePacket::NETWORK_ID)]
class ResourcePackClientResponseLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->status = $this->describeStatus($d, $p->status ?? null);
		$p->packIds = $d->list($p->packIds, static fn(PacketDescriber $d, ?string $id) : string => $d->string($id), static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedShortLE($count));
	}

	protected function describeStatus(PacketDescriber $d, ?ResourcePackClientResponseStatus $status) : ResourcePackClientResponseStatus{
		return ResourcePackClientResponseStatus::fromOrdinal($d->unsignedByte($status === null ? null : $status->toOrdinal() + ResourcePackClientResponsePacket::LEGACY_STATUS_OFFSET) - ResourcePackClientResponsePacket::LEGACY_STATUS_OFFSET);
	}
}
