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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\recipe\CraftingEntry;

#[DescribedFields]
class CraftingEntryListPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::CRAFTING_DATA_PACKET;

	/**
	 * @var CraftingEntry[]
	 * @phpstan-var list<CraftingEntry>
	 */
	public array $entries = [];
	public bool $cleanRecipes = false;

	/**
	 * @param CraftingEntry[] $entries
	 * @phpstan-param list<CraftingEntry> $entries
	 */
	public static function create(array $entries, bool $cleanRecipes) : self{
		$result = new self;
		$result->entries = $entries;
		$result->cleanRecipes = $cleanRecipes;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCraftingEntryList($this);
	}
}
