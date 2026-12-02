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

namespace pocketmine\network\mcpe\protocol\version\v1_21_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\CreativeItemEntry;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\CreativeItemEntryLayout as Root;

#[OverridesLayout(Root::class)]
class CreativeItemEntryLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CreativeItemEntry{
		$entryId = $d->unsignedVarInt($source->getEntryId());
		$item = $d->object($source->getItem(), $d->getLayouts()->itemStackWithoutStackId);
		$groupId = $d->unsignedVarInt($source->getGroupId());

		return new CreativeItemEntry($entryId, $item, $groupId);
	}
}
