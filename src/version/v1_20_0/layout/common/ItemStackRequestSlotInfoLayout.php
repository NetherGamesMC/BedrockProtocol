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
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestSlotInfo;

/**
 * @phpstan-extends TypeLayout<ItemStackRequestSlotInfo>
 */
class ItemStackRequestSlotInfoLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ItemStackRequestSlotInfo{
		$containerName = $d->object($source->getContainerName(), $d->getLayouts()->fullContainerName);
		$slotId = $d->unsignedByte($source->getSlotId());
		$stackId = $d->signedVarInt($source->getStackId());

		return new ItemStackRequestSlotInfo($containerName, $slotId, $stackId);
	}

	protected function createBlank() : ItemStackRequestSlotInfo{
		return new ItemStackRequestSlotInfo(new FullContainerName(0), 0, 0);
	}
}
