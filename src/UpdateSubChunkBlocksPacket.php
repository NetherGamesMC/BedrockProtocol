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
use pocketmine\network\mcpe\protocol\types\UpdateSubChunkBlocksPacketEntry;

#[DescribedFields]
class UpdateSubChunkBlocksPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::UPDATE_SUB_CHUNK_BLOCKS_PACKET;

	public BlockPosition $baseBlockPosition;

	/**
	 * @var UpdateSubChunkBlocksPacketEntry[]
	 * @phpstan-var list<UpdateSubChunkBlocksPacketEntry>
	 */
	public array $layer0Updates;
	/**
	 * @var UpdateSubChunkBlocksPacketEntry[]
	 * @phpstan-var list<UpdateSubChunkBlocksPacketEntry>
	 */
	public array $layer1Updates;

	/**
	 * @generate-create-func
	 * @param UpdateSubChunkBlocksPacketEntry[] $layer0Updates
	 * @phpstan-param list<UpdateSubChunkBlocksPacketEntry> $layer0Updates
	 * @param UpdateSubChunkBlocksPacketEntry[] $layer1Updates
	 * @phpstan-param list<UpdateSubChunkBlocksPacketEntry> $layer1Updates
	 */
	public static function create(BlockPosition $baseBlockPosition, array $layer0Updates, array $layer1Updates) : self{
		$result = new self;
		$result->baseBlockPosition = $baseBlockPosition;
		$result->layer0Updates = $layer0Updates;
		$result->layer1Updates = $layer1Updates;
		return $result;
	}

	public function getBaseBlockPosition() : BlockPosition{ return $this->baseBlockPosition; }

	/**
	 * @return UpdateSubChunkBlocksPacketEntry[]
	 * @phpstan-return list<UpdateSubChunkBlocksPacketEntry>
	 */
	public function getLayer0Updates() : array{ return $this->layer0Updates; }

	/**
	 * @return UpdateSubChunkBlocksPacketEntry[]
	 * @phpstan-return list<UpdateSubChunkBlocksPacketEntry>
	 */
	public function getLayer1Updates() : array{ return $this->layer1Updates; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleUpdateSubChunkBlocks($this);
	}
}
