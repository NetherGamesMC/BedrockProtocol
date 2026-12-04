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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;

/**
 * @phpstan-extends TypeLayout<ItemStackWrapper>
 */
class NetworkItemStackDescriptorLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ItemStackWrapper{
		$item = $source->getItemStack();
		$id = $d->signedShortLE($item->getId());
		$count = $d->unsignedShortLE($item->getCount());
		$meta = $d->unsignedVarInt($item->getMeta());
		$variant = 0;
		$stackId = 0;
		if($d->bool($source->getStackId() !== 0)){
			$variant = $d->unsignedVarInt($source->getStackIdVariant());
			$stackId = $d->signedVarInt($source->getStackId());
		}
		$blockRuntimeId = $d->unsignedVarInt($item->getBlockRuntimeId());
		$rawExtraData = $d->string($item->getRawExtraData());

		return new ItemStackWrapper($stackId, new ItemStack($id, $meta, $count, $blockRuntimeId, $rawExtraData), $variant);
	}

	protected function createBlank() : ItemStackWrapper{
		return new ItemStackWrapper(0, ItemStack::null());
	}
}
