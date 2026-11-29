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
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DropStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestSlotInfo;

/**
 * @phpstan-extends TypeLayout<DropStackRequestAction>
 */
class DropStackRequestActionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DropStackRequestAction{
		$count = $d->unsignedByte($source->getCount());
		$sourceSlot = $d->object($source->getSource(), $d->getLayouts()->itemStackRequestSlotInfo);
		$randomly = $d->bool($source->isRandomly());

		return new DropStackRequestAction($count, $sourceSlot, $randomly);
	}

	protected function createBlank() : DropStackRequestAction{
		return new DropStackRequestAction(0, new ItemStackRequestSlotInfo(new FullContainerName(0), 0, 0), false);
	}
}
