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
use pocketmine\network\mcpe\protocol\types\LocatorBarWaypointPayload;

#[DescribedFields]
class LocatorBarPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::LOCATOR_BAR_PACKET;

	/**
	 * @var LocatorBarWaypointPayload[]
	 * @phpstan-var list<LocatorBarWaypointPayload>
	 */
	public array $waypoints;

	/**
	 * @generate-create-func
	 * @param LocatorBarWaypointPayload[] $waypoints
	 * @phpstan-param list<LocatorBarWaypointPayload> $waypoints
	 */
	public static function create(array $waypoints) : self{
		$result = new self;
		$result->waypoints = $waypoints;
		return $result;
	}

	/**
	 * @return LocatorBarWaypointPayload[]
	 * @phpstan-return list<LocatorBarWaypointPayload>
	 */
	public function getWaypoints() : array{ return $this->waypoints; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleLocatorBar($this);
	}
}
