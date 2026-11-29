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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\MoveActorDeltaPacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<MoveActorDeltaPacket>
 */
#[DescribesPacket(MoveActorDeltaPacket::class, id: MoveActorDeltaPacket::NETWORK_ID)]
class MoveActorDeltaLayout extends PacketLayout{
	/**
	 * @return int[]|bool[]
	 * @phpstan-return array{int, bool, bool, bool}
	 */
	private static function unpackFlags(int $flags) : array{
		return [$flags, ($flags & MoveActorDeltaPacket::FLAG_GROUND) !== 0, ($flags & MoveActorDeltaPacket::FLAG_TELEPORT) !== 0, ($flags & MoveActorDeltaPacket::FLAG_FORCE_MOVE_LOCAL_ENTITY) !== 0];
	}

	/**
	 * @param int[]|bool[] $value
	 * @phpstan-param array{int, bool, bool, bool} $value
	 */
	private static function packFlags(array $value) : int{
		return $value[0];
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		[$flags, $p->onGround, $p->teleport, $p->forceMoveLocalEntity] = $d->mapped(
			[$p->getLegacyFlags(), $p->onGround, $p->teleport, $p->forceMoveLocalEntity],
			static fn(PacketDescriber $d, ?int $flags) : int => $d->unsignedShortLE($flags),
			self::unpackFlags(...),
			self::packFlags(...)
		);
		$p->xPos = ($flags & MoveActorDeltaPacket::FLAG_HAS_X) !== 0 ? $d->floatLE($p->xPos) : null;
		$p->yPos = ($flags & MoveActorDeltaPacket::FLAG_HAS_Y) !== 0 ? $d->floatLE($p->yPos) : null;
		$p->zPos = ($flags & MoveActorDeltaPacket::FLAG_HAS_Z) !== 0 ? $d->floatLE($p->zPos) : null;
		$p->pitch = ($flags & MoveActorDeltaPacket::FLAG_HAS_PITCH) !== 0 ? $d->rotationByte($p->pitch) : null;
		$p->yaw = ($flags & MoveActorDeltaPacket::FLAG_HAS_YAW) !== 0 ? $d->rotationByte($p->yaw) : null;
		$p->headYaw = ($flags & MoveActorDeltaPacket::FLAG_HAS_HEAD_YAW) !== 0 ? $d->rotationByte($p->headYaw) : null;
	}
}
