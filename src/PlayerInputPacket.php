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
class PlayerInputPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::PLAYER_INPUT_PACKET;

	public float $motionX;
	public float $motionY;
	public bool $jumping;
	public bool $sneaking;

	/**
	 * @generate-create-func
	 */
	public static function create(float $motionX, float $motionY, bool $jumping, bool $sneaking) : self{
		$result = new self;
		$result->motionX = $motionX;
		$result->motionY = $motionY;
		$result->jumping = $jumping;
		$result->sneaking = $sneaking;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handlePlayerInput($this);
	}
}
