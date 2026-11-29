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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;

/**
 * @phpstan-extends TypeLayout<NetworkInventoryAction>
 */
class NetworkInventoryActionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : NetworkInventoryAction{
		$action = new NetworkInventoryAction();
		$action->sourceType = $d->unsignedVarInt($source->sourceType);
		switch($action->sourceType){
			case NetworkInventoryAction::SOURCE_CONTAINER:
			case NetworkInventoryAction::SOURCE_TODO:
				$action->windowId = $d->signedVarInt($source->windowId);
				break;
			case NetworkInventoryAction::SOURCE_WORLD:
				$action->sourceFlags = $d->unsignedVarInt($source->sourceFlags);
				break;
			case NetworkInventoryAction::SOURCE_CREATIVE:
				break;
			default:
				throw new InvalidPacketDataException("Unknown inventory action source type $action->sourceType");
		}
		$action->inventorySlot = $d->unsignedVarInt($source->inventorySlot);
		$action->oldItem = $d->object($source->oldItem, $d->getLayouts()->itemStackWrapper);
		$action->newItem = $d->object($source->newItem, $d->getLayouts()->itemStackWrapper);

		return $action;
	}

	protected function createBlank() : NetworkInventoryAction{
		$action = new NetworkInventoryAction();
		$action->sourceType = NetworkInventoryAction::SOURCE_CREATIVE;
		$action->inventorySlot = 0;
		$action->oldItem = new ItemStackWrapper(0, ItemStack::null());
		$action->newItem = new ItemStackWrapper(0, ItemStack::null());

		return $action;
	}
}
