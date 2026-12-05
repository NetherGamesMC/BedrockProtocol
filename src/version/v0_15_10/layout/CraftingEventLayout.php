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

use pocketmine\network\mcpe\protocol\CraftingEventPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\network\mcpe\protocol\types\inventory\WindowIdMapping;

/**
 * @phpstan-extends PacketLayout<CraftingEventPacket>
 */
#[DescribesPacket(CraftingEventPacket::class, id: 0x30)]
final class CraftingEventLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->mapped($p->windowId ?? null, self::describeWindowId(...), WindowIdMapping::fromWire(...), WindowIdMapping::toWire(...));
		$p->windowType = $d->signedIntBE($p->windowType ?? null);
		$p->recipeUUID = $d->uuidBE($p->recipeUUID ?? null);
		$p->input = $d->list($p->input, self::describeItem(...), self::describeCount(...), 128, 2);
		$p->output = $d->list($p->output, self::describeItem(...), self::describeCount(...), 128, 2);
	}

	private static function describeWindowId(PacketDescriber $d, ?int $windowId) : int{
		return $d->unsignedByte($windowId);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->signedIntBE($count);
	}

	private static function describeItem(PacketDescriber $d, ?ItemStackWrapper $item) : ItemStackWrapper{
		return $d->object($item, $d->getLayouts()->itemStackWrapper);
	}
}
