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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\NetworkInventoryActionLayout as Root;

#[OverridesLayout(Root::class)]
class NetworkInventoryActionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : NetworkInventoryAction{
		$action = new NetworkInventoryAction();
		$action->sourceType = $d->unsignedVarInt($source->sourceType);
		$action->windowId = $d->doubleOptional($source->windowId, static fn(PacketDescriber $d, ?int $v) : int => $d->signedByte($v));
		$action->sourceFlags = $d->doubleOptional($source->sourceFlags, static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedVarInt($v));
		$action->inventorySlot = $d->unsignedVarInt($source->inventorySlot);
		$action->oldItem = $d->object($source->oldItem, $d->getLayouts()->networkItemStackDescriptor);
		$action->newItem = $d->object($source->newItem, $d->getLayouts()->networkItemStackDescriptor);

		return $action;
	}
}
