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

namespace pocketmine\network\mcpe\protocol\types\inventory\stackresponse;

use pocketmine\network\mcpe\protocol\types\inventory\FullContainerName;

final class ItemStackResponseContainerInfo{
	/**
	 * @param ItemStackResponseSlotInfo[] $slots
	 * @phpstan-param list<ItemStackResponseSlotInfo> $slots
	 */
	public function __construct(
		private FullContainerName $containerName,
		private array $slots
	){}

	public function getContainerName() : FullContainerName{ return $this->containerName; }

	/**
	 * @return ItemStackResponseSlotInfo[]
	 * @phpstan-return list<ItemStackResponseSlotInfo>
	 */
	public function getSlots() : array{ return $this->slots; }
}
