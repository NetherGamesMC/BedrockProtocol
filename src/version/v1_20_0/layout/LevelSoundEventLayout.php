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
use pocketmine\network\mcpe\protocol\layout\RefusesValues;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;

/**
 * @phpstan-extends PacketLayout<LevelSoundEventPacket>
 * @phpstan-implements RefusesValues<LevelSoundEventPacket>
 */
#[DescribesPacket(LevelSoundEventPacket::class, id: LevelSoundEventPacket::NETWORK_ID)]
class LevelSoundEventLayout extends PacketLayout implements RefusesValues{

	private const SOUNDS_FROM_1_26_30 = [
		LevelSoundEvent::GEYSER_ERUPTION_START => true,
		LevelSoundEvent::GEYSER_ERUPTION_ACTIVE => true,
		LevelSoundEvent::GEYSER_CONTINUOUS_ERUPTION_START => true,
		LevelSoundEvent::GEYSER_CONTINUOUS_ERUPTION_ACTIVE => true,
	];

	public static function hasNumberedSound(string $sound) : bool{
		return !isset(self::SOUNDS_FROM_1_26_30[$sound]) && LevelSoundEvent::toId($sound) !== -1;
	}

	public function accepts(Packet $packet) : bool{
		return self::hasNumberedSound($packet->sound);
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->sound = $d->mapped($p->sound ?? null, static fn(PacketDescriber $d, ?int $id) : int => $d->unsignedVarInt($id), static fn(int $id) : string => LevelSoundEvent::toString($id), static fn(string $sound) : int => LevelSoundEvent::toId($sound));
		$p->position = $d->vector3($p->position ?? null);
		$p->extraData = $p->sound === LevelSoundEvent::NOTE ?
			$d->mapped($p->extraData, static fn(PacketDescriber $d, ?int $extraData) : int => $d->signedVarInt($extraData), self::swapNoteInstruments(...), self::swapNoteInstruments(...)) :
			$d->signedVarInt($p->extraData);
		$p->entityType = $d->string($p->entityType);
		$p->isBabyMob = $d->bool($p->isBabyMob);
		$p->disableRelativeVolume = $d->bool($p->disableRelativeVolume);
	}

	private static function swapNoteInstruments(int $extraData) : int{
		$instrument = $extraData >> 8;
		$swapped = match($instrument){
			5 => 6,
			6 => 5,
			7 => 8,
			8 => 7,
			default => $instrument
		};
		return ($swapped << 8) | ($extraData & 0xff);
	}
}
