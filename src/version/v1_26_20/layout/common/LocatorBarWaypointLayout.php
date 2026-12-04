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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout\common;

use pocketmine\math\Vector2;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\LocatorBarWaypoint;
use pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common\LocatorBarWaypointLayout as Root;

#[OverridesLayout(Root::class)]
class LocatorBarWaypointLayout extends Root{
	private static function describeString(PacketDescriber $d, ?string $value) : string{
		return $d->string($value);
	}

	private static function describeIconSize(PacketDescriber $d, ?Vector2 $value) : Vector2{
		return $d->vector2($value);
	}

	public function describe(PacketDescriber $d, object $source) : LocatorBarWaypoint{
		$updateFlag = $d->unsignedIntLE($source->getUpdateFlag());
		$visible = $d->optional($source->getVisible(), self::describeBool(...));
		$worldPosition = $d->optional($source->getWorldPosition(), self::describeWorldPosition(...));
		$texturePath = $d->optional($source->getTexturePath(), self::describeString(...));
		$iconSize = $d->optional($source->getIconSize(), self::describeIconSize(...));
		$color = $d->optional($source->getColor(), self::describeColor(...));
		$clientPositionAuthority = $d->optional($source->getClientPositionAuthority(), self::describeBool(...));
		$actorUniqueId = $d->optional($source->getActorUniqueId(), self::describeActorUniqueId(...));

		return new LocatorBarWaypoint($updateFlag, $visible, $worldPosition, null, $texturePath, $iconSize, $color, $clientPositionAuthority, $actorUniqueId);
	}
}
