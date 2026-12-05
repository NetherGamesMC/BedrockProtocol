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
class RiderJumpPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::RIDER_JUMP_PACKET;

	public int $actorUniqueId;
	public int $jumpStrength;

	public static function create(int $actorUniqueId, int $jumpStrength) : self{
		$result = new self;
		$result->actorUniqueId = $actorUniqueId;
		$result->jumpStrength = $jumpStrength;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleRiderJump($this);
	}
}
