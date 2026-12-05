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
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessCraftingEntry;
use Ramsey\Uuid\Uuid;
use const PHP_INT_MAX;

/**
 * @phpstan-extends TypeLayout<ShapelessCraftingEntry>
 */
final class ShapelessCraftingEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ShapelessCraftingEntry{
		$ingredients = $d->list($source->ingredients, self::describeIngredient(...), self::describeCount(...), PHP_INT_MAX, 2);
		$results = $d->signedIntBE(1);
		if($results !== 1){
			throw new InvalidPacketDataException("Expected exactly one result in a shapeless recipe, got $results");
		}
		return new ShapelessCraftingEntry($ingredients, $d->shortIdItemStack($source->result), $d->uuidBE($source->id));
	}

	protected function createBlank() : ShapelessCraftingEntry{
		return new ShapelessCraftingEntry([], ItemStack::null(), Uuid::fromString(Uuid::NIL));
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->signedIntBE($count);
	}

	private static function describeIngredient(PacketDescriber $d, ?ItemStack $ingredient) : ItemStack{
		return $d->shortIdItemStack($ingredient);
	}
}
