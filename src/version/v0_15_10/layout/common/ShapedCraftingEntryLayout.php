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
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\recipe\ShapedCraftingEntry;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<ShapedCraftingEntry>
 */
final class ShapedCraftingEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ShapedCraftingEntry{
		$width = $d->signedIntBE($source->width);
		$height = $d->signedIntBE($source->height);
		if($width < 0 || $height < 0 || $width * $height > 9){
			throw new InvalidPacketDataException("Invalid shaped recipe size $width x $height");
		}
		$ingredients = [];
		for($row = 0; $row < $height; ++$row){
			$cells = [];
			for($column = 0; $column < $width; ++$column){
				$cells[] = $d->shortIdItemStack($source->ingredients[$row][$column] ?? ItemStack::null());
			}
			$ingredients[] = $cells;
		}
		$results = $d->signedIntBE(1);
		if($results !== 1){
			throw new InvalidPacketDataException("Expected exactly one result in a shaped recipe, got $results");
		}
		return new ShapedCraftingEntry($width, $height, $ingredients, $d->shortIdItemStack($source->result), $d->uuidBE($source->id));
	}

	protected function createBlank() : ShapedCraftingEntry{
		return new ShapedCraftingEntry(0, 0, [], ItemStack::null(), Uuid::fromString(Uuid::NIL));
	}
}
