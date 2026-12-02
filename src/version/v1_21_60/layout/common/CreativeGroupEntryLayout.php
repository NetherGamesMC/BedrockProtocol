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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\CreativeGroupEntry;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

/**
 * @phpstan-extends TypeLayout<CreativeGroupEntry>
 */
class CreativeGroupEntryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CreativeGroupEntry{
		$categoryId = $d->signedIntLE($source->getCategoryId());
		$categoryName = $d->string($source->getCategoryName());
		$icon = $d->object($source->getIcon(), $d->getLayouts()->itemStackWithoutStackId);

		return new CreativeGroupEntry($categoryId, $categoryName, $icon);
	}

	protected function createBlank() : CreativeGroupEntry{
		return new CreativeGroupEntry(0, '', ItemStack::null());
	}
}
