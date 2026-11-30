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

namespace pocketmine\network\mcpe\protocol\version\v1_20_60\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\LevelChunkPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\LevelChunkLayout as Previous;

#[DescribesPacket(LevelChunkPacket::class)]
class LevelChunkLayout extends Previous{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->chunkPosition = $d->object($p->chunkPosition ?? null, $d->getLayouts()->chunkPosition);
		$p->dimensionId = $d->signedVarInt($p->dimensionId);
		[$p->subChunkCount, $p->subChunkRequestLimit] = $this->describeCount($d, $p);
		$p->cacheEnabled = $d->bool($p->cacheEnabled ?? null);
		$p->usedBlobHashes = $this->describeCachedBlobHashes($d, $p);
		$p->extraPayload = $d->string($p->extraPayload ?? null);
	}
}
