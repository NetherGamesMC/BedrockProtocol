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
use pocketmine\network\mcpe\protocol\MobEquipmentPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<MobEquipmentPacket>
 */
#[DescribesPacket(MobEquipmentPacket::class, id: MobEquipmentPacket::NETWORK_ID)]
class MobEquipmentLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->item = $d->object($p->item ?? null, $d->getLayouts()->itemStackWrapper);
		$p->inventorySlot = $d->unsignedByte($p->inventorySlot ?? null);
		$p->hotbarSlot = $d->unsignedByte($p->hotbarSlot ?? null);
		$p->windowId = $d->unsignedByte($p->windowId);
	}
}
