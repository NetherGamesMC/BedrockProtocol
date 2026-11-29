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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\ChangeMobPropertyPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<ChangeMobPropertyPacket>
 */
#[DescribesPacket(ChangeMobPropertyPacket::class, id: ChangeMobPropertyPacket::NETWORK_ID)]
class ChangeMobPropertyLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorUniqueId = $d->actorUniqueId($p->actorUniqueId ?? null);
		$p->propertyName = $d->string($p->propertyName ?? null);
		$p->boolValue = $d->bool($p->boolValue ?? null);
		$p->stringValue = $d->string($p->stringValue ?? null);
		$p->intValue = $d->signedVarInt($p->intValue ?? null);
		$p->floatValue = $d->floatLE($p->floatValue ?? null);
	}
}
