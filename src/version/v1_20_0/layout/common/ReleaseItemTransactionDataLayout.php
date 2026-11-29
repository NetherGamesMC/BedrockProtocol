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
use pocketmine\network\mcpe\protocol\types\inventory\HandSlot;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\network\mcpe\protocol\types\inventory\ReleaseItemTransactionData;

/**
 * @phpstan-extends TypeLayout<ReleaseItemTransactionData>
 */
class ReleaseItemTransactionDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ReleaseItemTransactionData{
		$actions = $d->list($source->getActions(), static fn(PacketDescriber $d, ?NetworkInventoryAction $v) : NetworkInventoryAction => $d->object($v, $d->getLayouts()->networkInventoryAction));
		$actionType = $d->unsignedVarInt($source->getActionType());
		$hotbarSlot = $d->signedVarInt($source->getHotbarSlot());
		$itemInHand = $d->object($source->getItemInHand(), $d->getLayouts()->itemStackWrapper);
		$headPosition = $d->vector3($source->getHeadPosition());

		return ReleaseItemTransactionData::new($actions, $actionType, $hotbarSlot, $itemInHand, $headPosition, HandSlot::MAINHAND);
	}

	protected function createBlank() : ReleaseItemTransactionData{
		return ReleaseItemTransactionData::new([], 0, 0, new ItemStackWrapper(0, ItemStack::null()), new Vector3(0, 0, 0), HandSlot::MAINHAND);
	}
}
