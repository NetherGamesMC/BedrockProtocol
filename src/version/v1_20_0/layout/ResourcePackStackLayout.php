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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ResourcePackStackPacket;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackStackEntry;

/**
 * @phpstan-extends PacketLayout<ResourcePackStackPacket>
 */
#[DescribesPacket(ResourcePackStackPacket::class, id: ResourcePackStackPacket::NETWORK_ID)]
class ResourcePackStackLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mustAccept = $d->bool($p->mustAccept);
		$p->behaviorPackStack = $d->list($p->behaviorPackStack, static fn(PacketDescriber $d, ?ResourcePackStackEntry $item) : ResourcePackStackEntry => $d->object($item, $d->getLayouts()->resourcePackStackEntry), null, PHP_INT_MAX, 1);
		$p->resourcePackStack = $d->list($p->resourcePackStack, static fn(PacketDescriber $d, ?ResourcePackStackEntry $item) : ResourcePackStackEntry => $d->object($item, $d->getLayouts()->resourcePackStackEntry), null, PHP_INT_MAX, 1);
		$p->baseGameVersion = $d->string($p->baseGameVersion);
		$p->experiments = $d->object($p->experiments ?? null, $d->getLayouts()->experiments);
	}
}
