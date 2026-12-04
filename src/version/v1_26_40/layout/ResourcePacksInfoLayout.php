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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\ResourcePacksInfoPacket;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;
use pocketmine\network\mcpe\protocol\version\v1_21_90\layout\ResourcePacksInfoLayout as Previous;

#[DescribesPacket(ResourcePacksInfoPacket::class)]
class ResourcePacksInfoLayout extends Previous{

	protected function describeResourcePacks(PacketDescriber $d, ResourcePacksInfoPacket $p) : void{
		$p->resourcePackEntries = $d->list($p->resourcePackEntries, static fn(PacketDescriber $d, ?ResourcePackInfoEntry $entry) : ResourcePackInfoEntry => $d->object($entry, $d->getLayouts()->resourcePackInfoEntry));
	}
}
