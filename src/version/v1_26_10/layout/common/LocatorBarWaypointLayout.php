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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\LocatorBarWaypoint;
use pocketmine\network\mcpe\protocol\types\WorldPosition;

/**
 * @phpstan-extends TypeLayout<LocatorBarWaypoint>
 */
class LocatorBarWaypointLayout extends TypeLayout{
	protected static function describeBool(PacketDescriber $d, ?bool $value) : bool{
		return $d->bool($value);
	}

	protected static function describeColor(PacketDescriber $d, ?Color $value) : Color{
		return $d->color($value);
	}

	protected static function describeWorldPosition(PacketDescriber $d, ?WorldPosition $value) : WorldPosition{
		return $d->object($value, $d->getLayouts()->worldPosition);
	}

	protected static function describeActorUniqueId(PacketDescriber $d, ?int $value) : int{
		return $d->actorUniqueId($value);
	}

	private static function describeTextureId(PacketDescriber $d, ?int $value) : int{
		return $d->unsignedIntLE($value);
	}

	public function describe(PacketDescriber $d, object $source) : LocatorBarWaypoint{
		$updateFlag = $d->unsignedIntLE($source->getUpdateFlag());
		$visible = $d->optional($source->getVisible(), self::describeBool(...));
		$worldPosition = $d->optional($source->getWorldPosition(), self::describeWorldPosition(...));
		$textureId = $d->optional($source->getTextureId(), self::describeTextureId(...));
		$color = $d->optional($source->getColor(), self::describeColor(...));
		$clientPositionAuthority = $d->optional($source->getClientPositionAuthority(), self::describeBool(...));
		$actorUniqueId = $d->optional($source->getActorUniqueId(), self::describeActorUniqueId(...));

		return new LocatorBarWaypoint($updateFlag, $visible, $worldPosition, $textureId, null, null, $color, $clientPositionAuthority, $actorUniqueId);
	}

	protected function createBlank() : LocatorBarWaypoint{
		return new LocatorBarWaypoint(0, null, null, null, null, null, null, null, null);
	}
}
