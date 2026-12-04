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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\LocatorBarWaypoint;
use pocketmine\network\mcpe\protocol\types\LocatorBarWaypointPayload;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<LocatorBarWaypointPayload>
 */
class LocatorBarWaypointPayloadLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : LocatorBarWaypointPayload{
		$group = $d->uuid($source->getGroup());
		$waypoint = $d->object($source->getWaypoint(), $d->getLayouts()->locatorBarWaypoint);
		$action = $d->unsignedByte($source->getAction());

		return new LocatorBarWaypointPayload($group, $waypoint, $action);
	}

	protected function createBlank() : LocatorBarWaypointPayload{
		return new LocatorBarWaypointPayload(Uuid::fromString(Uuid::NIL), new LocatorBarWaypoint(0, null, null, null, null, null, null, null, null), 0);
	}
}
