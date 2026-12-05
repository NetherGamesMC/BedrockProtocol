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
use pocketmine\network\mcpe\protocol\MovePlayerPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<MovePlayerPacket>
 */
#[DescribesPacket(MovePlayerPacket::class, id: 0x10)]
final class MovePlayerLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->position = $d->vector3BE($p->position ?? null);
		$p->yaw = $d->floatBE($p->yaw ?? null);
		$p->headYaw = $d->floatBE($p->headYaw ?? null);
		$p->pitch = $d->floatBE($p->pitch ?? null);
		$p->mode = $d->mapped($p->mode, self::describeMode(...), self::decodeMode(...), self::encodeMode(...));
		$p->onGround = $d->bool($p->onGround);
	}

	private const MODE_ROTATION = 2;

	private static function describeMode(PacketDescriber $d, ?int $mode) : int{
		return $d->unsignedByte($mode);
	}

	private static function decodeMode(int $mode) : int{
		return $mode === self::MODE_ROTATION ? MovePlayerPacket::MODE_PITCH : $mode;
	}

	private static function encodeMode(int $mode) : int{
		return match($mode){
			MovePlayerPacket::MODE_PITCH => self::MODE_ROTATION,
			MovePlayerPacket::MODE_TELEPORT => MovePlayerPacket::MODE_RESET,
			default => $mode
		};
	}
}
