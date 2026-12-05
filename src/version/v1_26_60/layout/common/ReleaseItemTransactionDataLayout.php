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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\HandSlot;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\network\mcpe\protocol\types\inventory\ReleaseItemTransactionData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ReleaseItemTransactionDataLayout as Root;

#[OverridesLayout(Root::class)]
class ReleaseItemTransactionDataLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : ReleaseItemTransactionData{
		$actions = $d->list($source->getActions(), static fn(PacketDescriber $d, ?NetworkInventoryAction $v) : NetworkInventoryAction => $d->object($v, $d->getLayouts()->networkInventoryAction));
		$actionType = $d->signedVarInt($source->getActionType());
		$hotbarSlot = $d->signedVarInt($source->getHotbarSlot());
		$itemInHand = $d->object($source->getItemInHand(), $d->getLayouts()->networkItemStackDescriptor);
		$headPosition = $d->vector3($source->getHeadPosition());
		$hand = HandSlot::fromPacket($d->unsignedByte($source->getHand()->value));

		return ReleaseItemTransactionData::new($actions, $actionType, $hotbarSlot, $itemInHand, $headPosition, $hand);
	}
}
