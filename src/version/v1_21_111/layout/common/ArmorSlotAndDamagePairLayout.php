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

namespace pocketmine\network\mcpe\protocol\version\v1_21_111\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\ArmorSlot;
use pocketmine\network\mcpe\protocol\types\ArmorSlotAndDamagePair;

/**
 * @phpstan-extends TypeLayout<ArmorSlotAndDamagePair>
 */
class ArmorSlotAndDamagePairLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ArmorSlotAndDamagePair{
		$slot = ArmorSlot::fromPacket($d->signedVarInt($source->getSlot()->value));
		$damage = $d->unsignedShortLE($source->getDamage());

		return new ArmorSlotAndDamagePair($slot, $damage);
	}

	protected function createBlank() : ArmorSlotAndDamagePair{
		return new ArmorSlotAndDamagePair(ArmorSlot::HEAD, 0);
	}
}
