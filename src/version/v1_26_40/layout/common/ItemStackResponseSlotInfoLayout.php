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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponseSlotInfo;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ItemStackResponseSlotInfoLayout as Root;

#[OverridesLayout(Root::class)]
class ItemStackResponseSlotInfoLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : ItemStackResponseSlotInfo{
		$slot = $d->unsignedByte($source->getSlot());
		$hotbarSlot = $d->unsignedByte($source->getHotbarSlot());
		$count = $d->unsignedByte($source->getCount());
		$itemStackId = $d->doubleOptional($source->getItemStackId(), static fn(PacketDescriber $d, ?int $v) : int => $d->signedVarInt($v));
		$customName = $d->string($source->getCustomName());
		$filteredCustomName = $d->optional($source->getFilteredCustomName(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$durabilityCorrection = $d->signedVarInt($source->getDurabilityCorrection());

		return new ItemStackResponseSlotInfo($slot, $hotbarSlot, $count, $itemStackId, $customName, $filteredCustomName, $durabilityCorrection);
	}
}
