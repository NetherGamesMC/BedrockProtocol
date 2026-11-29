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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\AddItemActorPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\DescribesEntityMetadata;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AddItemActorPacket>
 */
#[DescribesPacket(AddItemActorPacket::class, id: AddItemActorPacket::NETWORK_ID)]
class AddItemActorLayout extends PacketLayout{
	use DescribesEntityMetadata;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorUniqueId = $d->actorUniqueId($p->actorUniqueId ?? null);
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->item = $d->object($p->item ?? null, $d->getLayouts()->itemStackWrapper);
		$p->position = $d->vector3($p->position ?? null);
		$p->motion = $d->vector3($p->motion ?? new Vector3(0, 0, 0));
		$p->metadata = $this->describeEntityMetadata($d, $p->metadata);
		$p->isFromFishing = $d->bool($p->isFromFishing);
	}
}
