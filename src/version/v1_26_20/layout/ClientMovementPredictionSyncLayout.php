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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout;

use pocketmine\network\mcpe\protocol\ClientMovementPredictionSyncPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\version\v1_21_130\layout\ClientMovementPredictionSyncLayout as Previous;

#[DescribesPacket(ClientMovementPredictionSyncPacket::class)]
class ClientMovementPredictionSyncLayout extends Previous{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$this->describeFlags($d, $p);
		$p->scale = $d->floatLE($p->scale ?? null);
		$p->width = $d->floatLE($p->width ?? null);
		$p->height = $d->floatLE($p->height ?? null);
		$p->movementSpeed = $d->floatLE($p->movementSpeed ?? null);
		$p->underwaterMovementSpeed = $d->floatLE($p->underwaterMovementSpeed ?? null);
		$p->lavaMovementSpeed = $d->floatLE($p->lavaMovementSpeed ?? null);
		$p->jumpStrength = $d->floatLE($p->jumpStrength ?? null);
		$p->health = $d->floatLE($p->health ?? null);
		$p->hunger = $d->floatLE($p->hunger ?? null);
		$p->frictionModifier = $d->floatLE($p->frictionModifier ?? null);
		$p->bounciness = $d->floatLE($p->bounciness ?? null);
		$p->airDragModifier = $d->floatLE($p->airDragModifier ?? null);
		$p->actorUniqueId = $d->actorUniqueId($p->actorUniqueId ?? null);
		$p->actorFlyingState = $d->bool($p->actorFlyingState ?? null);
	}

	protected function describeFlags(PacketDescriber $d, ClientMovementPredictionSyncPacket $p) : void{
		$p->flags = $d->bitSet($p->flags ?? null, 128);
	}
}
