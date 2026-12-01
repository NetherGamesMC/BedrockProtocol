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

namespace pocketmine\network\mcpe\protocol\version\v1_21_20\layout;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\PlayerArmorDamagePacket;
use pocketmine\network\mcpe\protocol\types\ArmorSlot;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\PlayerArmorDamageLayout as Previous;

#[DescribesPacket(PlayerArmorDamagePacket::class)]
class PlayerArmorDamageLayout extends Previous{
	protected const SLOTS = [
		0 => ArmorSlot::HEAD,
		1 => ArmorSlot::TORSO,
		2 => ArmorSlot::LEGS,
		3 => ArmorSlot::FEET,
		4 => ArmorSlot::BODY,
	];
}
