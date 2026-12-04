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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerUpdateEntityOverridesPacket;
use pocketmine\network\mcpe\protocol\types\OverrideUpdateType;
use pocketmine\network\mcpe\protocol\version\v1_21_70\layout\PlayerUpdateEntityOverridesLayout as Previous;

#[DescribesPacket(PlayerUpdateEntityOverridesPacket::class)]
class PlayerUpdateEntityOverridesLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorUniqueId = $d->actorUniqueId($p->actorUniqueId ?? null);
		$p->propertyIndex = $d->unsignedVarInt($p->propertyIndex ?? null);
		$p->updateType = OverrideUpdateType::fromOrdinal($d->unsignedVarInt(($p->updateType ?? null)?->toOrdinal()));
		$innerType = $d->string($p->updateType->value);
		if($innerType !== $p->updateType->value){
			throw new InvalidPacketDataException("Unexpected inner type, expected {$p->updateType->value}, got $innerType");
		}
		$this->describeOverrideValue($d, $p);
	}
}
