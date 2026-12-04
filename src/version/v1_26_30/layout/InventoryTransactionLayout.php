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
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryTransactionChangedSlotsHack;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\InventoryTransactionLayout as Previous;

#[DescribesPacket(InventoryTransactionPacket::class)]
class InventoryTransactionLayout extends Previous{

	protected function describeChangedSlots(PacketDescriber $d, InventoryTransactionPacket $p) : void{
		$p->requestChangedSlots = $d->optional($p->requestChangedSlots, static fn(PacketDescriber $d, ?array $slots) : array => $d->list($slots, static fn(PacketDescriber $d, ?InventoryTransactionChangedSlotsHack $v) : InventoryTransactionChangedSlotsHack => $d->object($v, $d->getLayouts()->inventoryTransactionChangedSlotsHack)));
	}
}
