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
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\UseItemOnEntityTransactionDataLayout as Root;

#[OverridesLayout(Root::class)]
class UseItemOnEntityTransactionDataLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : UseItemOnEntityTransactionData{
		$actions = $d->list($source->getActions(), static fn(PacketDescriber $d, ?NetworkInventoryAction $v) : NetworkInventoryAction => $d->object($v, $d->getLayouts()->networkInventoryAction));
		$actorRuntimeId = $d->actorRuntimeId($source->getActorRuntimeId());
		$actionType = $d->signedVarInt($source->getActionType());
		$hotbarSlot = $d->signedVarInt($source->getHotbarSlot());
		$hand = HandSlot::fromPacket($d->unsignedByte($source->getHand()->value));
		$itemInHand = $d->object($source->getItemInHand(), $d->getLayouts()->networkItemStackDescriptor);
		$playerPosition = $d->vector3($source->getPlayerPosition());
		$clickPosition = $d->vector3($source->getClickPosition());

		return UseItemOnEntityTransactionData::new($actions, $actorRuntimeId, $actionType, $hotbarSlot, $hand, $itemInHand, $playerPosition, $clickPosition);
	}
}
