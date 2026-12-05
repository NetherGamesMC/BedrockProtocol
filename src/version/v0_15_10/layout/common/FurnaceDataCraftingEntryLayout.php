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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\recipe\FurnaceCraftingEntry;

/**
 * @phpstan-extends TypeLayout<FurnaceCraftingEntry>
 */
final class FurnaceDataCraftingEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : FurnaceCraftingEntry{
		$input = $d->signedIntBE(($source->inputId << 16) | ($source->inputMeta ?? 0));
		return new FurnaceCraftingEntry($input >> 16, $input & 0xffff, $d->shortIdItemStack($source->result));
	}

	protected function createBlank() : FurnaceCraftingEntry{
		return new FurnaceCraftingEntry(0, null, ItemStack::null());
	}
}
