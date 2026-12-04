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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InventorySlotPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\FullContainerName;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;

/**
 * @phpstan-extends PacketLayout<InventorySlotPacket>
 */
#[DescribesPacket(InventorySlotPacket::class)]
class InventorySlotLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->unsignedVarInt($p->windowId ?? null);
		$p->inventorySlot = $d->unsignedVarInt($p->inventorySlot ?? null);
		$p->containerName = $d->optional($p->containerName ?? null, static fn(PacketDescriber $d, ?FullContainerName $name) : FullContainerName => $d->object($name, $d->getLayouts()->fullContainerName));
		$p->storage = $d->optional($p->storage ?? null, static fn(PacketDescriber $d, ?ItemStackWrapper $item) : ItemStackWrapper => $d->object($item, $d->getLayouts()->networkItemStackDescriptor));
		$p->item = $d->object($p->item ?? null, $d->getLayouts()->networkItemStackDescriptor);
	}
}
