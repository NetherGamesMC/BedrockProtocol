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
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

/**
 * @phpstan-extends TypeLayout<ItemStack>
 */
class ItemStackWithoutStackIdLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ItemStack{
		$id = $d->signedVarInt($source->getId());
		if($id === 0){
			return ItemStack::null();
		}
		$count = $d->unsignedShortLE($source->getCount());
		$meta = $d->unsignedVarInt($source->getMeta());
		$blockRuntimeId = $d->signedVarInt($source->getBlockRuntimeId());
		$rawExtraData = $d->string($source->getRawExtraData());

		return new ItemStack($id, $meta, $count, $blockRuntimeId, $rawExtraData);
	}

	protected function createBlank() : ItemStack{
		return ItemStack::null();
	}
}
