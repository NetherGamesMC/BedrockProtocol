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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InventoryContentPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;

/**
 * @phpstan-extends PacketLayout<InventoryContentPacket>
 */
#[DescribesPacket(InventoryContentPacket::class)]
class InventoryContentLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->unsignedVarInt($p->windowId ?? null);
		$p->items = $d->list($p->items, static fn(PacketDescriber $d, ?ItemStackWrapper $item) : ItemStackWrapper => $d->object($item, $d->getLayouts()->networkItemStackDescriptor), null, PHP_INT_MAX, 1);
		$p->containerName = $d->object($p->containerName ?? null, $d->getLayouts()->fullContainerName);
		$p->storage = $d->object($p->storage ?? null, $d->getLayouts()->networkItemStackDescriptor);
	}
}
