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

use pocketmine\network\mcpe\protocol\CraftingDataPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\recipe\FurnaceRecipe;

/**
 * @phpstan-extends TypeLayout<FurnaceRecipe>
 */
class FurnaceRecipeWithDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : FurnaceRecipe{
		$inputId = $d->signedVarInt($source->getInputId());
		$inputMeta = $d->signedVarInt($source->getInputMeta() ?? 0);
		$result = $d->object($source->getResult(), $d->getLayouts()->itemStackWithoutStackId);
		$blockName = $d->string($source->getBlockName());

		return new FurnaceRecipe(CraftingDataPacket::ENTRY_FURNACE_DATA, $inputId, $inputMeta, $result, $blockName);
	}

	protected function createBlank() : FurnaceRecipe{
		return new FurnaceRecipe(CraftingDataPacket::ENTRY_FURNACE_DATA, 0, 0, ItemStack::null(), '');
	}
}
