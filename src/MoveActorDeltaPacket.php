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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;

#[DescribedFields]
class MoveActorDeltaPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::MOVE_ACTOR_DELTA_PACKET;

	/** Legacy (<= 1.26.30) wire flags. From 1.26.40, these are represented by optionals and bools. */
	public const FLAG_HAS_X = 0x01;
	public const FLAG_HAS_Y = 0x02;
	public const FLAG_HAS_Z = 0x04;
	public const FLAG_HAS_PITCH = 0x08;
	public const FLAG_HAS_YAW = 0x10;
	public const FLAG_HAS_HEAD_YAW = 0x20;
	public const FLAG_GROUND = 0x40;
	public const FLAG_TELEPORT = 0x80;
	public const FLAG_FORCE_MOVE_LOCAL_ENTITY = 0x100;

	public int $actorRuntimeId;
	public ?float $xPos = null;
	public ?float $yPos = null;
	public ?float $zPos = null;
	public ?float $pitch = null;
	public ?float $yaw = null;
	public ?float $headYaw = null;
	public bool $onGround = false;
	public bool $teleport = false; //force move in the docs
	public bool $forceMoveLocalEntity = false; //force move local entity in the docs
	/** >= ProtocolInfo::PROTOCOL_1_26_40 */
	public bool $forceCompletion = false;
	/**
	 * >= ProtocolInfo::PROTOCOL_1_26_50
	 * Expected number of ticks before the next movement update, used for position interpolation duration on the client.
	 */
	public int $ticks = 0;

	/**
	 * @generate-create-func
	 */
	public static function create(
		int $actorRuntimeId,
		?float $xPos,
		?float $yPos,
		?float $zPos,
		?float $pitch,
		?float $yaw,
		?float $headYaw,
		bool $onGround,
		bool $teleport,
		bool $forceMoveLocalEntity,
		bool $forceCompletion,
		int $ticks,
	) : self{
		$result = new self;
		$result->actorRuntimeId = $actorRuntimeId;
		$result->xPos = $xPos;
		$result->yPos = $yPos;
		$result->zPos = $zPos;
		$result->pitch = $pitch;
		$result->yaw = $yaw;
		$result->headYaw = $headYaw;
		$result->onGround = $onGround;
		$result->teleport = $teleport;
		$result->forceMoveLocalEntity = $forceMoveLocalEntity;
		$result->forceCompletion = $forceCompletion;
		$result->ticks = $ticks;
		return $result;
	}

	/**
	 * Returns the legacy (<= 1.26.30) flags bitfield derived from this packet's fields.
	 */
	public function getLegacyFlags() : int{
		return
			($this->xPos !== null ? self::FLAG_HAS_X : 0) |
			($this->yPos !== null ? self::FLAG_HAS_Y : 0) |
			($this->zPos !== null ? self::FLAG_HAS_Z : 0) |
			($this->pitch !== null ? self::FLAG_HAS_PITCH : 0) |
			($this->yaw !== null ? self::FLAG_HAS_YAW : 0) |
			($this->headYaw !== null ? self::FLAG_HAS_HEAD_YAW : 0) |
			($this->onGround ? self::FLAG_GROUND : 0) |
			($this->teleport ? self::FLAG_TELEPORT : 0) |
			($this->forceMoveLocalEntity ? self::FLAG_FORCE_MOVE_LOCAL_ENTITY : 0);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleMoveActorDelta($this);
	}
}
