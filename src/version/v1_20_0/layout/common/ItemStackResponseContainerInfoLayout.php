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
use pocketmine\network\mcpe\protocol\types\inventory\FullContainerName;
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponseContainerInfo;
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponseSlotInfo;

/**
 * @phpstan-extends TypeLayout<ItemStackResponseContainerInfo>
 */
class ItemStackResponseContainerInfoLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ItemStackResponseContainerInfo{
		$containerName = $d->object($source->getContainerName(), $d->getLayouts()->fullContainerName);
		$slots = $d->list($source->getSlots(), static fn(PacketDescriber $d, ?ItemStackResponseSlotInfo $v) : ItemStackResponseSlotInfo => $d->object($v, $d->getLayouts()->itemStackResponseSlotInfo));

		return new ItemStackResponseContainerInfo($containerName, $slots);
	}

	protected function createBlank() : ItemStackResponseContainerInfo{
		return new ItemStackResponseContainerInfo(new FullContainerName(0), []);
	}
}
