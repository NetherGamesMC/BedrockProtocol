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
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/**
 * @phpstan-extends PacketLayout<PlaySoundPacket>
 */
#[DescribesPacket(PlaySoundPacket::class, id: PlaySoundPacket::NETWORK_ID)]
class PlaySoundLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->soundName = $d->string($p->soundName ?? null);
		$this->describePosition($d, $p);
		$p->volume = $d->floatLE($p->volume ?? null);
		$p->pitch = $d->floatLE($p->pitch ?? null);
	}

	protected function describePosition(PacketDescriber $d, PlaySoundPacket $p) : void{
		[$p->x, $p->y, $p->z] = $d->mapped(
			isset($p->x, $p->y, $p->z) ? [$p->x, $p->y, $p->z] : null,
			static fn(PacketDescriber $d, ?BlockPosition $position) : BlockPosition => $d->blockPosition($position, false),
			static fn(BlockPosition $position) : array => [$position->getX() / 8, $position->getY() / 8, $position->getZ() / 8],
			static fn(array $position) : BlockPosition => new BlockPosition((int) ($position[0] * 8), (int) ($position[1] * 8), (int) ($position[2] * 8))
		);
	}
}
