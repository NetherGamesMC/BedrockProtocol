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
use pocketmine\network\mcpe\protocol\types\telemetry\TelemetryEventData;

#[DescribedFields]
class TelemetryEventPacket extends DataPacket implements ClientboundPacket, ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::TELEMETRY_EVENT_PACKET;

	public int $actorUniqueId = -1;
	public int $eventType;
	public bool $usePlayerId = true;
	public ?TelemetryEventData $data = null;

	public static function create(int $actorUniqueId, int $eventType, bool $usePlayerId, ?TelemetryEventData $data) : self{
		$result = new self;
		$result->actorUniqueId = $actorUniqueId;
		$result->eventType = $eventType;
		$result->usePlayerId = $usePlayerId;
		$result->data = $data;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleTelemetryEvent($this);
	}
}
