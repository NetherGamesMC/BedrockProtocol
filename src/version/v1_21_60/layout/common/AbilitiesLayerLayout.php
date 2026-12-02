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

namespace pocketmine\network\mcpe\protocol\version\v1_21_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\AbilitiesLayer;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\AbilitiesLayerLayout as Root;

#[OverridesLayout(Root::class)]
class AbilitiesLayerLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : AbilitiesLayer{
		$layerId = $d->unsignedShortLE($source->getLayerId());
		[$set, $values] = self::boolAbilityMasks($source);
		$set |= ($source->getFlySpeed() !== null ? 1 << AbilitiesLayer::ABILITY_FLY_SPEED : 0)
			| ($source->getVerticalFlySpeed() !== null ? 1 << AbilitiesLayer::ABILITY_VERTICAL_FLY_SPEED : 0)
			| ($source->getWalkSpeed() !== null ? 1 << AbilitiesLayer::ABILITY_WALK_SPEED : 0);
		$set = $d->unsignedIntLE($set);
		$values = $d->unsignedIntLE($values);
		$flySpeed = self::describeSpeed($d, $source->getFlySpeed(), $set, AbilitiesLayer::ABILITY_FLY_SPEED);
		$verticalFlySpeed = self::describeSpeed($d, $source->getVerticalFlySpeed(), $set, AbilitiesLayer::ABILITY_VERTICAL_FLY_SPEED);
		$walkSpeed = self::describeSpeed($d, $source->getWalkSpeed(), $set, AbilitiesLayer::ABILITY_WALK_SPEED);

		return new AbilitiesLayer($layerId, self::boolAbilities($set, $values), $flySpeed, $verticalFlySpeed, $walkSpeed);
	}
}
