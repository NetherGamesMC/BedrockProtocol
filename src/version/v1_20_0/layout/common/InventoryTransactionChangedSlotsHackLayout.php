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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryTransactionChangedSlotsHack;

/**
 * @phpstan-extends TypeLayout<InventoryTransactionChangedSlotsHack>
 */
class InventoryTransactionChangedSlotsHackLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : InventoryTransactionChangedSlotsHack{
		$containerId = $d->unsignedByte($source->getContainerId());
		$changedSlotIndexes = $d->list($source->getChangedSlotIndexes(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedByte($v));

		return new InventoryTransactionChangedSlotsHack($containerId, $changedSlotIndexes);
	}

	protected function createBlank() : InventoryTransactionChangedSlotsHack{
		return new InventoryTransactionChangedSlotsHack(0, []);
	}
}
