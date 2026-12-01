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

namespace pocketmine\network\mcpe\protocol\version\v1_21_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InventorySlotPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\FullContainerName;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;

/**
 * @phpstan-extends PacketLayout<InventorySlotPacket>
 */
#[DescribesPacket(InventorySlotPacket::class)]
class InventorySlotLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->unsignedVarInt($p->windowId ?? null);
		$p->inventorySlot = $d->unsignedVarInt($p->inventorySlot ?? null);
		$p->containerName = $d->object($p->containerName ?? new FullContainerName(0), $d->getLayouts()->fullContainerName);
		$p->storage = $d->object($p->storage ?? new ItemStackWrapper(0, ItemStack::null()), $d->getLayouts()->itemStackWrapper);
		$p->item = $d->object($p->item ?? null, $d->getLayouts()->itemStackWrapper);
	}
}
