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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<LevelEventPacket>
 */
#[DescribesPacket(LevelEventPacket::class, id: 0x16)]
final class LevelEventLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->eventId = $d->signedShortBE($p->eventId ?? null);
		$p->position = $d->vector3BE($p->position ?? new Vector3(0, 0, 0));
		$p->eventData = $d->signedIntBE($p->eventData ?? null);
	}
}
