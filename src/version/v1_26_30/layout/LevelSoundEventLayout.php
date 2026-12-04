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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<LevelSoundEventPacket>
 */
#[DescribesPacket(LevelSoundEventPacket::class)]
class LevelSoundEventLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->sound = $d->string($p->sound ?? null);
		$p->position = $d->vector3($p->position ?? null);
		$p->extraData = $d->signedVarInt($p->extraData);
		$p->entityType = $d->string($p->entityType);
		$p->isBabyMob = $d->bool($p->isBabyMob);
		$p->disableRelativeVolume = $d->bool($p->disableRelativeVolume);
		$p->actorUniqueId = $d->signedLongLE($p->actorUniqueId);
		$p->firePosition = $d->optional($p->firePosition, static fn(PacketDescriber $d, ?Vector3 $firePosition) : Vector3 => $d->vector3($firePosition));
	}
}
