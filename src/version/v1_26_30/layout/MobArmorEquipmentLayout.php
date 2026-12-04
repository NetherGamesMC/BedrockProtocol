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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\MobArmorEquipmentPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\version\v1_21_20\layout\MobArmorEquipmentLayout as Previous;

#[DescribesPacket(MobArmorEquipmentPacket::class)]
class MobArmorEquipmentLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->head = $d->object($p->head ?? null, $d->getLayouts()->networkItemStackDescriptor);
		$p->chest = $d->object($p->chest ?? null, $d->getLayouts()->networkItemStackDescriptor);
		$p->legs = $d->object($p->legs ?? null, $d->getLayouts()->networkItemStackDescriptor);
		$p->feet = $d->object($p->feet ?? null, $d->getLayouts()->networkItemStackDescriptor);
		$p->body = $d->object($p->body ?? null, $d->getLayouts()->networkItemStackDescriptor);
	}
}
