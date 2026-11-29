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
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\layout\RefusesValues;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\LevelEvent;
use pocketmine\network\mcpe\protocol\types\ParticleIds;

/**
 * @phpstan-extends PacketLayout<LevelEventPacket>
 * @phpstan-implements RefusesValues<LevelEventPacket>
 */
#[DescribesPacket(LevelEventPacket::class, id: LevelEventPacket::NETWORK_ID)]
class LevelEventLayout extends PacketLayout implements RefusesValues{

	private const PARTICLE_BITS = LevelEvent::ADD_PARTICLE_MASK - 1;

	public function accepts(Packet $packet) : bool{
		return $packet->eventId !== (LevelEvent::ADD_PARTICLE_MASK | ParticleIds::BREEZE_WIND_EXPLOSION);
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->eventId = $d->mapped($p->eventId ?? null, static fn(PacketDescriber $d, ?int $eventId) : int => $d->signedVarInt($eventId), self::particleFromWire(...), self::particleToWire(...));
		$p->position = $d->vector3($p->position ?? new Vector3(0, 0, 0));
		$p->eventData = $d->signedVarInt($p->eventData ?? null);
	}

	private static function addsParticle(int $eventId) : bool{
		return ($eventId & ~self::PARTICLE_BITS) === LevelEvent::ADD_PARTICLE_MASK;
	}

	private static function particleFromWire(int $eventId) : int{
		return self::addsParticle($eventId) && ($eventId & self::PARTICLE_BITS) >= ParticleIds::BREEZE_WIND_EXPLOSION ? $eventId + 1 : $eventId;
	}

	private static function particleToWire(int $eventId) : int{
		return self::addsParticle($eventId) && ($eventId & self::PARTICLE_BITS) >= ParticleIds::BREEZE_WIND_EXPLOSION ? $eventId - 1 : $eventId;
	}
}
