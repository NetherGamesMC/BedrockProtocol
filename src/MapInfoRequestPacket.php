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
use pocketmine\network\mcpe\protocol\types\MapInfoRequestPacketClientPixel;

#[DescribedFields]
class MapInfoRequestPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::MAP_INFO_REQUEST_PACKET;

	public int $mapId;
	/**
	 * @var MapInfoRequestPacketClientPixel[]
	 * @phpstan-var list<MapInfoRequestPacketClientPixel>
	 */
	public array $clientPixels = [];

	/**
	 * @generate-create-func
	 * @param MapInfoRequestPacketClientPixel[] $clientPixels
	 * @phpstan-param list<MapInfoRequestPacketClientPixel> $clientPixels
	 */
	public static function create(int $mapId, array $clientPixels) : self{
		$result = new self;
		$result->mapId = $mapId;
		$result->clientPixels = $clientPixels;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleMapInfoRequest($this);
	}
}
