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

namespace pocketmine\network\mcpe\protocol\types\inventory;

final class InventoryTransactionChangedSlotsHack{
	/**
	 * @param int[] $changedSlotIndexes
	 * @phpstan-param list<int> $changedSlotIndexes
	 */
	public function __construct(
		private int $containerId,
		private array $changedSlotIndexes
	){}

	public function getContainerId() : int{ return $this->containerId; }

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getChangedSlotIndexes() : array{ return $this->changedSlotIndexes; }
}
