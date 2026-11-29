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
use pocketmine\network\mcpe\protocol\ResourcePacksInfoPacket;
use pocketmine\network\mcpe\protocol\types\resourcepacks\BehaviorPackInfoEntry;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;

/**
 * @phpstan-extends PacketLayout<ResourcePacksInfoPacket>
 */
#[DescribesPacket(ResourcePacksInfoPacket::class, id: ResourcePacksInfoPacket::NETWORK_ID)]
class ResourcePacksInfoLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mustAccept = $d->bool($p->mustAccept);
		$p->hasScripts = $d->bool($p->hasScripts);
		$this->describeBehaviorPacks($d, $p);
		$this->describeResourcePacks($d, $p);
	}

	protected function describeBehaviorPacks(PacketDescriber $d, ResourcePacksInfoPacket $p) : void{
		$p->forceServerPacks = $d->bool($p->forceServerPacks);
		$p->behaviorPackEntries = $d->list($p->behaviorPackEntries, static fn(PacketDescriber $d, ?BehaviorPackInfoEntry $entry) : BehaviorPackInfoEntry => $d->object($entry, $d->getLayouts()->behaviorPackInfoEntry), static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedShortLE($count), 0xffff);
	}

	protected function describeResourcePacks(PacketDescriber $d, ResourcePacksInfoPacket $p) : void{
		$p->resourcePackEntries = $d->list($p->resourcePackEntries, static fn(PacketDescriber $d, ?ResourcePackInfoEntry $entry) : ResourcePackInfoEntry => $d->object($entry, $d->getLayouts()->resourcePackInfoEntry), static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedShortLE($count), 0xffff);
	}
}
