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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10;

use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\types\entity\AttributeIds;
use function array_flip;

final class AttributeNames{

	private const NAMES = [
		AttributeIds::ABSORPTION => "generic.absorption",
		AttributeIds::SATURATION => "player.saturation",
		AttributeIds::EXHAUSTION => "player.exhaustion",
		AttributeIds::KNOCKBACK_RESISTANCE => "generic.knockbackResistance",
		AttributeIds::HEALTH => "generic.health",
		AttributeIds::MOVEMENT => "generic.movementSpeed",
		AttributeIds::FOLLOW_RANGE => "generic.followRange",
		AttributeIds::HUNGER => "player.hunger",
		AttributeIds::ATTACK_DAMAGE => "generic.attackDamage",
		AttributeIds::EXPERIENCE_LEVEL => "player.level",
		AttributeIds::EXPERIENCE => "player.experience",
	];

	private function __construct(){
		//NOOP
	}

	public static function toWire(string $id) : string{
		return self::NAMES[$id] ?? throw new InvalidPacketDataException("The attribute $id does not exist in this protocol");
	}

	public static function fromWire(string $name) : string{
		return array_flip(self::NAMES)[$name] ?? throw new InvalidPacketDataException("The attribute $name is not known");
	}
}
