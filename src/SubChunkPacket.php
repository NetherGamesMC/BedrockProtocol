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
use pocketmine\network\mcpe\protocol\types\SubChunkPacketEntry;
use pocketmine\network\mcpe\protocol\types\SubChunkPosition;

#[DescribedFields]
class SubChunkPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SUB_CHUNK_PACKET;

	public bool $cacheEnabled;
	public int $dimension;
	public SubChunkPosition $baseSubChunkPosition;
	/**
	 * @var SubChunkPacketEntry[]
	 * @phpstan-var list<SubChunkPacketEntry>
	 */
	public array $entries;

	/**
	 * @generate-create-func
	 * @param SubChunkPacketEntry[] $entries
	 * @phpstan-param list<SubChunkPacketEntry> $entries
	 */
	public static function create(bool $cacheEnabled, int $dimension, SubChunkPosition $baseSubChunkPosition, array $entries) : self{
		$result = new self;
		$result->cacheEnabled = $cacheEnabled;
		$result->dimension = $dimension;
		$result->baseSubChunkPosition = $baseSubChunkPosition;
		$result->entries = $entries;
		return $result;
	}

	public function isCacheEnabled() : bool{ return $this->cacheEnabled; }

	public function getDimension() : int{ return $this->dimension; }

	public function getBaseSubChunkPosition() : SubChunkPosition{ return $this->baseSubChunkPosition; }

	/**
	 * @return SubChunkPacketEntry[]
	 * @phpstan-return list<SubChunkPacketEntry>
	 */
	public function getEntries() : array{ return $this->entries; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleSubChunk($this);
	}
}
