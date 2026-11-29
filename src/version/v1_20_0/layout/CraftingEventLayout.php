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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\CraftingEventPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;

/**
 * @phpstan-extends PacketLayout<CraftingEventPacket>
 */
#[DescribesPacket(CraftingEventPacket::class, id: CraftingEventPacket::NETWORK_ID)]
class CraftingEventLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->unsignedByte($p->windowId ?? null);
		$p->windowType = $d->signedVarInt($p->windowType ?? null);
		$p->recipeUUID = $d->uuid($p->recipeUUID ?? null);
		$p->input = $d->list($p->input, static fn(PacketDescriber $d, ?ItemStackWrapper $item) : ItemStackWrapper => $d->object($item, $d->getLayouts()->itemStackWrapper), null, 128, 1);
		$p->output = $d->list($p->output, static fn(PacketDescriber $d, ?ItemStackWrapper $item) : ItemStackWrapper => $d->object($item, $d->getLayouts()->itemStackWrapper), null, 128, 1);
	}
}
