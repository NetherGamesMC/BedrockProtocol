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
use pocketmine\network\mcpe\protocol\types\AttributeLayerSyncPayload;

#[DescribedFields]
class ClientboundAttributeLayerSyncPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_ATTRIBUTE_LAYER_SYNC_PACKET;

	public AttributeLayerSyncPayload $payload;

	/**
	 * @generate-create-func
	 */
	public static function create(AttributeLayerSyncPayload $payload) : self{
		$result = new self;
		$result->payload = $payload;
		return $result;
	}

	public function getPayload() : AttributeLayerSyncPayload{ return $this->payload; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundAttributeLayerSync($this);
	}
}
