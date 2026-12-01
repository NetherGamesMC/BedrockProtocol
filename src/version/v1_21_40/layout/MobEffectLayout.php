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

namespace pocketmine\network\mcpe\protocol\version\v1_21_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\MobEffectPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<MobEffectPacket>
 */
#[DescribesPacket(MobEffectPacket::class)]
class MobEffectLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->eventId = $d->unsignedByte($p->eventId ?? null);
		$p->effectId = $d->signedVarInt($p->effectId ?? null);
		$p->amplifier = $d->signedVarInt($p->amplifier);
		$p->particles = $d->bool($p->particles);
		$p->duration = $d->signedVarInt($p->duration);
		$p->tick = $d->unsignedVarLong($p->tick);
	}
}
