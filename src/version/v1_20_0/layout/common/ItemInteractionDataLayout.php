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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\inventory\HandSlot;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryTransactionChangedSlotsHack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\network\mcpe\protocol\types\inventory\PredictedResult;
use pocketmine\network\mcpe\protocol\types\inventory\TriggerType;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemTransactionData;
use pocketmine\network\mcpe\protocol\types\ItemInteractionData;

/**
 * @phpstan-extends TypeLayout<ItemInteractionData>
 */
class ItemInteractionDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ItemInteractionData{
		$requestId = $d->signedVarInt($source->getRequestId());
		$requestChangedSlots = $requestId !== 0 ? $d->list($source->getRequestChangedSlots() ?? [], static fn(PacketDescriber $d, ?InventoryTransactionChangedSlotsHack $v) : InventoryTransactionChangedSlotsHack => $d->object($v, $d->getLayouts()->inventoryTransactionChangedSlotsHack)) : null;
		$transactionData = $d->object($source->getTransactionData(), $d->getLayouts()->playerAuthInputUseItemTransactionData);

		return new ItemInteractionData($requestId, $requestChangedSlots, $transactionData);
	}

	protected function createBlank() : ItemInteractionData{
		return new ItemInteractionData(0, null, UseItemTransactionData::new([], 0, TriggerType::UNKNOWN, new BlockPosition(0, 0, 0), 0, 0, HandSlot::MAINHAND, new ItemStackWrapper(0, ItemStack::null()), new Vector3(0, 0, 0), new Vector3(0, 0, 0), 0, PredictedResult::FAILURE, 0));
	}
}
