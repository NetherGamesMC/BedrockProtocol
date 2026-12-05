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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/**
 * @phpstan-extends TypeLayout<PlaySoundPacket>
 */
class PlaySoundPacketLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PlaySoundPacket{
		$soundName = $d->string($source->soundName);
		$position = $d->blockPosition(new BlockPosition((int) ($source->x * 8), (int) ($source->y * 8), (int) ($source->z * 8)));
		$volume = $d->floatLE($source->volume);
		$pitch = $d->floatLE($source->pitch);
		$loopCount = $d->signedVarInt($source->loopCount);
		$bypassListenerRangeCheck = $d->bool($source->bypassListenerRangeCheck);
		$serverSoundHandle = $d->optional($source->serverSoundHandle, static fn(PacketDescriber $d, ?int $handle) : int => $d->unsignedLongLE($handle));
		$playbackPositionSeconds = $d->optional($source->playbackPositionSeconds, static fn(PacketDescriber $d, ?float $seconds) : float => $d->floatLE($seconds));

		return PlaySoundPacket::create($soundName, $position->getX() / 8, $position->getY() / 8, $position->getZ() / 8, $volume, $pitch, $loopCount, $bypassListenerRangeCheck, $serverSoundHandle, $playbackPositionSeconds);
	}

	protected function createBlank() : PlaySoundPacket{
		return PlaySoundPacket::create('', 0.0, 0.0, 0.0, 0.0, 0.0, 0, false, null, null);
	}
}
