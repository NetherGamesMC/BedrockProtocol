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
use pocketmine\network\mcpe\protocol\LevelChunkPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\utils\Limits;

/**
 * @phpstan-extends PacketLayout<LevelChunkPacket>
 */
#[DescribesPacket(LevelChunkPacket::class, id: LevelChunkPacket::NETWORK_ID)]
class LevelChunkLayout extends PacketLayout{
	private const CLIENT_REQUEST_FULL_COLUMN_FAKE_COUNT = Limits::UINT32_MAX;
	private const CLIENT_REQUEST_TRUNCATED_COLUMN_FAKE_COUNT = Limits::UINT32_MAX - 1;

	protected const MAX_BLOB_HASHES = 64;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->chunkPosition = $d->object($p->chunkPosition ?? null, $d->getLayouts()->chunkPosition);
		[$p->subChunkCount, $p->subChunkRequestLimit] = $this->describeCount($d, $p);
		$p->cacheEnabled = $d->bool($p->cacheEnabled ?? null);
		$p->usedBlobHashes = $this->describeCachedBlobHashes($d, $p);
		$p->extraPayload = $d->string($p->extraPayload ?? null);
	}

	/**
	 * @return array{int, int|null}
	 */
	protected function describeCount(PacketDescriber $d, LevelChunkPacket $p) : array{
		$limit = $p->subChunkRequestLimit ?? null;
		$wireCount = $d->unsignedVarInt(match(true){
			!isset($p->subChunkCount) => null,
			$limit === null => $p->subChunkCount,
			$limit < 0 => self::CLIENT_REQUEST_FULL_COLUMN_FAKE_COUNT,
			default => self::CLIENT_REQUEST_TRUNCATED_COLUMN_FAKE_COUNT,
		});
		return match($wireCount){
			self::CLIENT_REQUEST_FULL_COLUMN_FAKE_COUNT => [0, LevelChunkPacket::SUB_CHUNK_REQUEST_LIMIT_NONE],
			self::CLIENT_REQUEST_TRUNCATED_COLUMN_FAKE_COUNT => [0, $d->unsignedShortLE($limit)],
			default => [$wireCount, null],
		};
	}

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	protected function describeCachedBlobHashes(PacketDescriber $d, LevelChunkPacket $p) : array{
		return $p->cacheEnabled ? $this->describeBlobHashes($d, $p->usedBlobHashes) : [];
	}

	/**
	 * @param int[] $hashes
	 * @phpstan-param list<int> $hashes
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	protected function describeBlobHashes(PacketDescriber $d, array $hashes) : array{
		return $d->list($hashes, static fn(PacketDescriber $d, ?int $hash) : int => $d->unsignedLongLE($hash), null, self::MAX_BLOB_HASHES, 8);
	}
}
