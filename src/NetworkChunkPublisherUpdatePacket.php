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
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\ChunkPosition;

#[DescribedFields]
class NetworkChunkPublisherUpdatePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::NETWORK_CHUNK_PUBLISHER_UPDATE_PACKET;

	public BlockPosition $blockPosition;
	public int $radius;
	/**
	 * @var ChunkPosition[]
	 * @phpstan-var list<ChunkPosition>
	 */
	public array $savedChunks = [];

	public const MAX_SAVED_CHUNKS = 9216;

	/**
	 * @generate-create-func
	 * @param ChunkPosition[] $savedChunks
	 * @phpstan-param list<ChunkPosition> $savedChunks
	 */
	public static function create(BlockPosition $blockPosition, int $radius, array $savedChunks) : self{
		$result = new self;
		$result->blockPosition = $blockPosition;
		$result->radius = $radius;
		$result->savedChunks = $savedChunks;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleNetworkChunkPublisherUpdate($this);
	}
}
