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
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\network\mcpe\protocol\types\inventory\PredictedResult;
use pocketmine\network\mcpe\protocol\types\inventory\TriggerType;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemTransactionData;

/**
 * @phpstan-extends TypeLayout<UseItemTransactionData>
 */
class UseItemTransactionDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : UseItemTransactionData{
		$actions = $this->describeActions($d, $source->getActions());
		$actionType = $d->unsignedVarInt($source->getActionType());
		$blockPosition = $d->blockPosition($source->getBlockPosition(), false);
		$face = $d->signedVarInt($source->getFace());
		$hotbarSlot = $d->signedVarInt($source->getHotbarSlot());
		$itemInHand = $d->object($source->getItemInHand(), $d->getLayouts()->itemStackWrapper);
		$playerPosition = $d->vector3($source->getPlayerPosition());
		$clickPosition = $d->vector3($source->getClickPosition());
		$blockRuntimeId = $d->unsignedVarInt($source->getBlockRuntimeId());

		return UseItemTransactionData::new($actions, $actionType, TriggerType::UNKNOWN, $blockPosition, $face, $hotbarSlot, HandSlot::MAINHAND, $itemInHand, $playerPosition, $clickPosition, $blockRuntimeId, PredictedResult::SUCCESS, 0);
	}

	/**
	 * @param NetworkInventoryAction[] $actions
	 * @phpstan-param list<NetworkInventoryAction> $actions
	 * @return NetworkInventoryAction[]
	 * @phpstan-return list<NetworkInventoryAction>
	 */
	protected function describeActions(PacketDescriber $d, array $actions) : array{
		return $d->list($actions, static fn(PacketDescriber $d, ?NetworkInventoryAction $v) : NetworkInventoryAction => $d->object($v, $d->getLayouts()->networkInventoryAction));
	}

	protected function createBlank() : UseItemTransactionData{
		return UseItemTransactionData::new([], 0, TriggerType::UNKNOWN, new BlockPosition(0, 0, 0), 0, 0, HandSlot::MAINHAND, new ItemStackWrapper(0, ItemStack::null()), new Vector3(0, 0, 0), new Vector3(0, 0, 0), 0, PredictedResult::SUCCESS, 0);
	}
}
