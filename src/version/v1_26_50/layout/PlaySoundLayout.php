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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\version\v1_26_40\layout\PlaySoundLayout as Previous;

#[DescribesPacket(PlaySoundPacket::class)]
class PlaySoundLayout extends Previous{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->soundName = $d->string($p->soundName ?? null);
		$this->describePosition($d, $p);
		$p->volume = $d->floatLE($p->volume ?? null);
		$p->pitch = $d->floatLE($p->pitch ?? null);
		$p->loopCount = $d->signedVarInt($p->loopCount);
		$p->bypassListenerRangeCheck = $d->bool($p->bypassListenerRangeCheck);
		$p->serverSoundHandle = $d->optional($p->serverSoundHandle, static fn(PacketDescriber $d, ?int $handle) : int => $d->unsignedLongLE($handle));
		$p->playbackPositionSeconds = $d->optional($p->playbackPositionSeconds, static fn(PacketDescriber $d, ?float $seconds) : float => $d->floatLE($seconds));
	}
}
