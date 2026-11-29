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
use pocketmine\network\mcpe\protocol\types\ChunkCacheBlob;

#[DescribedFields]
class ClientCacheMissResponsePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENT_CACHE_MISS_RESPONSE_PACKET;

	/**
	 * @var ChunkCacheBlob[]
	 * @phpstan-var list<ChunkCacheBlob>
	 */
	public array $blobs = [];

	/**
	 * @generate-create-func
	 * @param ChunkCacheBlob[] $blobs
	 * @phpstan-param list<ChunkCacheBlob> $blobs
	 */
	public static function create(array $blobs) : self{
		$result = new self;
		$result->blobs = $blobs;
		return $result;
	}

	/**
	 * @return ChunkCacheBlob[]
	 */
	public function getBlobs() : array{
		return $this->blobs;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientCacheMissResponse($this);
	}
}
