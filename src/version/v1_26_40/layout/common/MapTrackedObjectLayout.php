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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\MapTrackedObject;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\MapTrackedObjectLayout as Root;

#[OverridesLayout(Root::class)]
class MapTrackedObjectLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : MapTrackedObject{
		$object = new MapTrackedObject();
		$object->type = $d->unsignedIntLE($source->type);
		$object->actorUniqueId = $d->optional($source->actorUniqueId, static fn(PacketDescriber $d, ?int $v) : int => $d->actorUniqueId($v));
		$object->blockPosition = $d->optional($source->blockPosition, static fn(PacketDescriber $d, ?BlockPosition $v) : BlockPosition => $d->blockPosition($v));

		return $object;
	}
}
