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
use pocketmine\network\mcpe\protocol\LevelSoundEventPacketV1;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<LevelSoundEventPacketV1>
 */
#[DescribesPacket(LevelSoundEventPacketV1::class, id: LevelSoundEventPacketV1::NETWORK_ID)]
class LevelSoundEventV1Layout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->sound = $d->unsignedByte($p->sound ?? null);
		$p->position = $d->vector3($p->position ?? null);
		$p->extraData = $d->signedVarInt($p->extraData);
		$p->entityType = $d->signedVarInt($p->entityType);
		$p->isBabyMob = $d->bool($p->isBabyMob);
		$p->disableRelativeVolume = $d->bool($p->disableRelativeVolume);
	}
}
