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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\FullChunkDataPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<FullChunkDataPacket>
 */
#[DescribesPacket(FullChunkDataPacket::class, id: 0x34)]
final class FullChunkDataLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->chunkX = $d->signedIntBE($p->chunkX ?? null);
		$p->chunkZ = $d->signedIntBE($p->chunkZ ?? null);
		$p->order = $d->unsignedByte($p->order);
		$p->data = $d->string($p->data ?? null, self::describeLength(...));
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedIntBE($length);
	}
}
