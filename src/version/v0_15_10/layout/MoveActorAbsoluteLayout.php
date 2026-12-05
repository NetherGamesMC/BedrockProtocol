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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\MoveActorAbsolutePacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<MoveActorAbsolutePacket>
 */
#[DescribesPacket(MoveActorAbsolutePacket::class, id: 0x0f)]
final class MoveActorAbsoluteLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->position = $d->vector3BE($p->position ?? null);
		$p->pitch = $d->rotationByte($p->pitch ?? null);
		$p->headYaw = $d->rotationByte($p->headYaw ?? null);
		$p->yaw = $d->rotationByte($p->yaw ?? null);
	}
}
