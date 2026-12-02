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

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ItemTypeEntryLayout as Root;

/**
 * @phpstan-extends TypeLayout<ItemTypeEntry>
 */
#[OverridesLayout(Root::class)]
class ItemTypeEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ItemTypeEntry{
		return new ItemTypeEntry(
			$d->string($source->getStringId()),
			$d->signedShortLE($source->getNumericId()),
			$d->bool($source->isComponentBased()),
			$d->signedVarInt($source->getVersion()),
			$d->compoundNbt($source->getComponentNbt())
		);
	}

	protected function createBlank() : ItemTypeEntry{
		return new ItemTypeEntry('', -1, false, -1, new CacheableNbt(new CompoundTag()));
	}
}
