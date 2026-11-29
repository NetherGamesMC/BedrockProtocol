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
use pocketmine\network\mcpe\protocol\types\SyncWorldClocksPayload;

#[DescribedFields]
class SyncWorldClocksPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SYNC_WORLD_CLOCKS_PACKET;

	public SyncWorldClocksPayload $payload;

	/**
	 * @generate-create-func
	 */
	public static function create(SyncWorldClocksPayload $payload) : self{
		$result = new self;
		$result->payload = $payload;
		return $result;
	}

	public function getPayload() : SyncWorldClocksPayload{ return $this->payload; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleSyncWorldClocks($this);
	}
}
