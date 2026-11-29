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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\ChunkPosition;
use pocketmine\network\mcpe\protocol\types\DimensionIds;

#[DescribedFields]
class LevelChunkPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::LEVEL_CHUNK_PACKET;

	/**
	 * Value of {@link LevelChunkPacket::getSubChunkRequestLimit()} meaning the client may request all subchunks as
	 * needed up to the top of the world (no limit).
	 * Before 1.26.40 this was encoded as a special sub chunk count; any negative limit is treated this way when encoding
	 * for those versions.
	 */
	public const SUB_CHUNK_REQUEST_LIMIT_NONE = -1;

	public ChunkPosition $chunkPosition;
	public int $dimensionId = DimensionIds::OVERWORLD;
	public int $subChunkCount;
	/**
	 * null = client sub-chunk requests disabled. Negative ({@link LevelChunkPacket::SUB_CHUNK_REQUEST_LIMIT_NONE}) =
	 * requests enabled without a limit (full column).
	 */
	public ?int $subChunkRequestLimit;
	public bool $cacheEnabled;
	/**
	 * @var int[]
	 * @phpstan-var list<int>
	 */
	public array $usedBlobHashes = [];
	public string $extraPayload;
	/**
	 * Whether the server biome data overrides the client biome data.
	 * >= ProtocolInfo::PROTOCOL_1_26_60
	 */
	public bool $clientBiomeUpdate = false;

	/**
	 * @generate-create-func
	 * @param int[] $usedBlobHashes
	 * @phpstan-param list<int> $usedBlobHashes
	 * @phpstan-param DimensionIds::* $dimensionId
	 */
	public static function create(
		ChunkPosition $chunkPosition,
		int $dimensionId,
		int $subChunkCount,
		?int $subChunkRequestLimit,
		bool $cacheEnabled,
		array $usedBlobHashes,
		string $extraPayload,
		bool $clientBiomeUpdate,
	) : self{
		$result = new self;
		$result->chunkPosition = $chunkPosition;
		$result->dimensionId = $dimensionId;
		$result->subChunkCount = $subChunkCount;
		$result->subChunkRequestLimit = $subChunkRequestLimit;
		$result->cacheEnabled = $cacheEnabled;
		$result->usedBlobHashes = $usedBlobHashes;
		$result->extraPayload = $extraPayload;
		$result->clientBiomeUpdate = $clientBiomeUpdate;
		return $result;
	}

	public function getChunkPosition() : ChunkPosition{ return $this->chunkPosition; }

	public function getDimensionId() : int{ return $this->dimensionId; }

	public function getSubChunkCount() : int{
		return $this->subChunkCount;
	}

	public function getSubChunkRequestLimit() : ?int{
		return $this->subChunkRequestLimit;
	}

	public function isClientSubChunkRequestsEnabled() : bool{
		return $this->subChunkRequestLimit !== null;
	}

	/** @deprecated incorrect name */
	public function isClientSubChunkRequestEnabled() : bool{
		return $this->isClientSubChunkRequestsEnabled();
	}

	public function isCacheEnabled() : bool{
		return $this->cacheEnabled;
	}

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getUsedBlobHashes() : array{
		return $this->usedBlobHashes;
	}

	public function getExtraPayload() : string{
		return $this->extraPayload;
	}

	/** >= ProtocolInfo::PROTOCOL_1_26_60 */
	public function isClientBiomeUpdate() : bool{ return $this->clientBiomeUpdate; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleLevelChunk($this);
	}
}
