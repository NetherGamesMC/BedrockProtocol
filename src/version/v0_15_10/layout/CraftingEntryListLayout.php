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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\CraftingEntryListPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\recipe\CraftingEntry;
use pocketmine\network\mcpe\protocol\types\recipe\EnchantListCraftingEntry;
use pocketmine\network\mcpe\protocol\types\recipe\FurnaceCraftingEntry;
use pocketmine\network\mcpe\protocol\types\recipe\MultiCraftingEntry;
use pocketmine\network\mcpe\protocol\types\recipe\ShapedCraftingEntry;
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessCraftingEntry;
use const PHP_INT_MAX;

/**
 * @phpstan-extends PacketLayout<CraftingEntryListPacket>
 */
#[DescribesPacket(CraftingEntryListPacket::class, id: 0x2f)]
final class CraftingEntryListLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->entries = $d->list($p->entries, self::describeEntry(...), self::describeCount(...), PHP_INT_MAX, 8);
		$p->cleanRecipes = $d->bool($p->cleanRecipes);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->signedIntBE($count);
	}

	private static function describeFrameLength(PacketDescriber $d, ?int $length) : int{
		return $d->signedIntBE($length);
	}

	private static function describeEntry(PacketDescriber $d, ?CraftingEntry $entry) : CraftingEntry{
		$type = $d->signedIntBE($entry?->getType());
		$layouts = $d->getLayouts();
		return match($type){
			CraftingEntry::TYPE_SHAPELESS => $d->framedObject($entry instanceof ShapelessCraftingEntry ? $entry : null, $layouts->shapelessCraftingEntry, self::describeFrameLength(...)),
			CraftingEntry::TYPE_SHAPED => $d->framedObject($entry instanceof ShapedCraftingEntry ? $entry : null, $layouts->shapedCraftingEntry, self::describeFrameLength(...)),
			CraftingEntry::TYPE_FURNACE => $d->framedObject($entry instanceof FurnaceCraftingEntry ? $entry : null, $layouts->furnaceCraftingEntry, self::describeFrameLength(...)),
			CraftingEntry::TYPE_FURNACE_DATA => $d->framedObject($entry instanceof FurnaceCraftingEntry ? $entry : null, $layouts->furnaceDataCraftingEntry, self::describeFrameLength(...)),
			CraftingEntry::TYPE_MULTI => $d->framedObject($entry instanceof MultiCraftingEntry ? $entry : null, $layouts->multiCraftingEntry, self::describeFrameLength(...)),
			CraftingEntry::TYPE_ENCHANT_LIST => $d->framedObject($entry instanceof EnchantListCraftingEntry ? $entry : null, $layouts->enchantListCraftingEntry, self::describeFrameLength(...)),
			default => throw new InvalidPacketDataException("Unknown crafting entry type $type"),
		};
	}
}
