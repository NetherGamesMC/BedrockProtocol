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

use pocketmine\network\mcpe\protocol\ContainerSetContentPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\WindowIdMapping;

/**
 * @phpstan-extends PacketLayout<ContainerSetContentPacket>
 */
#[DescribesPacket(ContainerSetContentPacket::class, id: 0x2e)]
final class ContainerSetContentLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->mapped($p->windowId ?? null, self::describeWindowId(...), WindowIdMapping::fromWire(...), WindowIdMapping::toWire(...));
		$p->slots = $d->list($p->slots, self::describeSlot(...), self::describeCount(...), 0xffff, 2);
		$p->hotbar = $d->list($p->hotbar, self::describeHotbarSlot(...), self::describeCount(...), 0xffff, 4);
	}

	private static function describeWindowId(PacketDescriber $d, ?int $windowId) : int{
		return $d->unsignedByte($windowId);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedShortBE($count);
	}

	private static function describeSlot(PacketDescriber $d, ?ItemStack $item) : ItemStack{
		return $d->shortIdItemStack($item);
	}

	private static function describeHotbarSlot(PacketDescriber $d, ?int $slot) : int{
		return $d->signedIntBE($slot);
	}
}
