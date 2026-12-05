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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\HandSlot;
use pocketmine\network\mcpe\protocol\types\inventory\PredictedResult;
use pocketmine\network\mcpe\protocol\types\inventory\TriggerType;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemTransactionData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\UseItemTransactionDataLayout as Root;

#[OverridesLayout(Root::class)]
class UseItemTransactionDataLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : UseItemTransactionData{
		$actions = $this->describeActions($d, $source->getActions());
		$actionType = $d->signedVarInt($source->getActionType());
		$triggerType = TriggerType::fromPacket($d->unsignedByte($source->getTriggerType()->value));
		$blockPosition = $d->blockPosition($source->getBlockPosition(), true);
		$face = $d->unsignedByte($source->getFace());
		$hotbarSlot = $d->signedVarInt($source->getHotbarSlot());
		$hand = HandSlot::fromPacket($d->unsignedByte($source->getHand()->value));
		$itemInHand = $d->object($source->getItemInHand(), $d->getLayouts()->networkItemStackDescriptor);
		$playerPosition = $d->vector3($source->getPlayerPosition());
		$clickPosition = $d->vector3($source->getClickPosition());
		$blockRuntimeId = $d->unsignedVarInt($source->getBlockRuntimeId());
		$clientInteractPrediction = PredictedResult::fromPacket($d->unsignedByte($source->getClientInteractPrediction()->value));
		$clientCooldownState = $d->unsignedByte($source->getClientCooldownState());

		return UseItemTransactionData::new($actions, $actionType, $triggerType, $blockPosition, $face, $hotbarSlot, $hand, $itemInHand, $playerPosition, $clickPosition, $blockRuntimeId, $clientInteractPrediction, $clientCooldownState);
	}
}
