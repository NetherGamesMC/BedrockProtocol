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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryTransactionChangedSlotsHack;
use pocketmine\network\mcpe\protocol\types\ItemInteractionData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ItemInteractionDataLayout as Root;

#[OverridesLayout(Root::class)]
class ItemInteractionDataLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : ItemInteractionData{
		$requestId = $d->signedVarInt($source->getRequestId());
		$requestChangedSlots = $d->optional($source->getRequestChangedSlots(), static fn(PacketDescriber $d, ?array $slots) : array => $d->list($slots, static fn(PacketDescriber $d, ?InventoryTransactionChangedSlotsHack $v) : InventoryTransactionChangedSlotsHack => $d->object($v, $d->getLayouts()->inventoryTransactionChangedSlotsHack)));
		$d->dummyOptional();
		$d->dummyOptional();
		$transactionData = $d->object($source->getTransactionData(), $d->getLayouts()->playerAuthInputUseItemTransactionData);

		return new ItemInteractionData($requestId, $requestChangedSlots, $transactionData);
	}
}
