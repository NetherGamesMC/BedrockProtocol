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

#[DescribedFields]
class FullChunkDataPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::FULL_CHUNK_DATA_PACKET;

	public const ORDER_COLUMNS = 0;
	public const ORDER_LAYERED = 1;

	public int $chunkX;
	public int $chunkZ;
	public int $order = self::ORDER_COLUMNS;
	public string $data;

	public static function create(int $chunkX, int $chunkZ, string $data, int $order) : self{
		$result = new self;
		$result->chunkX = $chunkX;
		$result->chunkZ = $chunkZ;
		$result->data = $data;
		$result->order = $order;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleFullChunkData($this);
	}
}
