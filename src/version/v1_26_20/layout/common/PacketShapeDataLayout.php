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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\version\v1_21_90\layout\common\PacketShapeDataLayout as Root;
use pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common\PacketShapeDataLayout as Parent_;

#[OverridesLayout(Root::class)]
class PacketShapeDataLayout extends Parent_{
	protected function describeMaximumRenderDistance(PacketDescriber $d, ?float $maximumRenderDistance) : ?float{
		return $d->optional($maximumRenderDistance, static fn(PacketDescriber $d, ?float $distance) : float => $d->floatLE($distance));
	}

	protected function describeAttachedEntity(PacketDescriber $d, ?int $id) : int{
		return $d->actorUniqueId($id);
	}
}
