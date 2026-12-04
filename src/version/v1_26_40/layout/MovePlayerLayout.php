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
use pocketmine\network\mcpe\protocol\MovePlayerPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\MovePlayerTeleportData;

/**
 * @phpstan-extends PacketLayout<MovePlayerPacket>
 */
#[DescribesPacket(MovePlayerPacket::class)]
class MovePlayerLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->position = $d->vector3($p->position ?? null);
		$p->pitch = $d->floatLE($p->pitch ?? null);
		$p->yaw = $d->floatLE($p->yaw ?? null);
		$p->headYaw = $d->floatLE($p->headYaw ?? null);
		$p->mode = $d->unsignedByte($p->mode);
		$p->onGround = $d->bool($p->onGround);
		$p->ridingActorRuntimeId = $d->actorRuntimeId($p->ridingActorRuntimeId);
		$p->telemetryData = $d->optional($p->telemetryData, static fn(PacketDescriber $d, ?MovePlayerTeleportData $data) : MovePlayerTeleportData => $d->object($data, $d->getLayouts()->movePlayerTeleportData));
		$p->tick = $d->unsignedVarLong($p->tick);
	}
}
