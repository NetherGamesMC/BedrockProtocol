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
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\MoveActorDeltaPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<MoveActorDeltaPacket>
 */
#[DescribesPacket(MoveActorDeltaPacket::class)]
class MoveActorDeltaLayout extends PacketLayout{
	private static function describeCoordinate(PacketDescriber $d, ?float $value) : float{
		return $d->floatLE($value);
	}

	private static function describeRotation(PacketDescriber $d, ?float $value) : float{
		return $d->rotationByte($value);
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->xPos = $d->optional($p->xPos, self::describeCoordinate(...));
		$p->yPos = $d->optional($p->yPos, self::describeCoordinate(...));
		$p->zPos = $d->optional($p->zPos, self::describeCoordinate(...));
		$p->pitch = $d->optional($p->pitch, self::describeRotation(...));
		$p->yaw = $d->optional($p->yaw, self::describeRotation(...));
		$p->headYaw = $d->optional($p->headYaw, self::describeRotation(...));
		$p->onGround = $d->bool($p->onGround);
		$p->teleport = $d->bool($p->teleport);
		$p->forceMoveLocalEntity = $d->bool($p->forceMoveLocalEntity);
		$p->forceCompletion = $d->bool($p->forceCompletion);
	}
}
