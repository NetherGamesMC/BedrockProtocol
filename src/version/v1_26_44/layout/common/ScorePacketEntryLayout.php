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

namespace pocketmine\network\mcpe\protocol\version\v1_26_44\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common\ScorePacketEntryLayout as Root;

#[OverridesLayout(Root::class)]
class ScorePacketEntryLayout extends Root{

	protected function describeRemovedObjective(PacketDescriber $d, ?string $objectiveName) : ?string{
		return $d->doubleOptional($objectiveName, static fn(PacketDescriber $d, ?string $name) : string => $d->string($name));
	}
}
