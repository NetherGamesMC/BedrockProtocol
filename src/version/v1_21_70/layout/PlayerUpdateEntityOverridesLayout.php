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

namespace pocketmine\network\mcpe\protocol\version\v1_21_70\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerUpdateEntityOverridesPacket;
use pocketmine\network\mcpe\protocol\types\OverrideUpdateType;

/**
 * @phpstan-extends PacketLayout<PlayerUpdateEntityOverridesPacket>
 */
#[DescribesPacket(PlayerUpdateEntityOverridesPacket::class, id: PlayerUpdateEntityOverridesPacket::NETWORK_ID)]
class PlayerUpdateEntityOverridesLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorUniqueId = $d->actorRuntimeId($p->actorUniqueId ?? null);
		$p->propertyIndex = $d->unsignedVarInt($p->propertyIndex ?? null);
		$p->updateType = OverrideUpdateType::fromOrdinal($d->unsignedByte(($p->updateType ?? null)?->toOrdinal()));
		$this->describeOverrideValue($d, $p);
	}

	protected function describeOverrideValue(PacketDescriber $d, PlayerUpdateEntityOverridesPacket $p) : void{
		if($p->updateType === OverrideUpdateType::SET_INT_OVERRIDE){
			$p->intOverrideValue = $d->signedIntLE($p->intOverrideValue);
		}elseif($p->updateType === OverrideUpdateType::SET_FLOAT_OVERRIDE){
			$p->floatOverrideValue = $d->floatLE($p->floatOverrideValue);
		}
	}
}
