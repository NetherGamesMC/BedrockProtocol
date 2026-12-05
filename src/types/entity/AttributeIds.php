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

namespace pocketmine\network\mcpe\protocol\types\entity;

final class AttributeIds{

	public const ABSORPTION = "minecraft:absorption";
	public const SATURATION = "minecraft:player.saturation";
	public const EXHAUSTION = "minecraft:player.exhaustion";
	public const KNOCKBACK_RESISTANCE = "minecraft:knockback_resistance";
	public const HEALTH = "minecraft:health";
	public const MOVEMENT = "minecraft:movement";
	public const FOLLOW_RANGE = "minecraft:follow_range";
	public const HUNGER = "minecraft:player.hunger";
	public const ATTACK_DAMAGE = "minecraft:attack_damage";
	public const EXPERIENCE_LEVEL = "minecraft:player.level";
	public const EXPERIENCE = "minecraft:player.experience";

	private function __construct(){
		//NOOP
	}
}
