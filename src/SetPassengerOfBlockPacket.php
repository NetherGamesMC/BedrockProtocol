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
use pocketmine\network\mcpe\protocol\types\PassengerOfBlockData;

#[DescribedFields]
final class SetPassengerOfBlockPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;

	public const NETWORK_ID = ProtocolInfo::SET_PASSENGER_OF_BLOCK_PACKET;

	public int $actorUniqueId;

	public ?PassengerOfBlockData $passengerData;

	/**
	 * @generate-create-func
	 */
	public static function create(int $actorUniqueId, ?PassengerOfBlockData $passengerData) : self{
		$result = new self;
		$result->actorUniqueId = $actorUniqueId;
		$result->passengerData = $passengerData;
		return $result;
	}

	public function getActorUniqueId() : int{
		return $this->actorUniqueId;
	}

	public function getPassengerData() : ?PassengerOfBlockData{
		return $this->passengerData;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleSetPassengerOfBlock($this);
	}
}
