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
class CreatePhotoPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CREATE_PHOTO_PACKET;

	public int $actorUniqueId;
	public string $photoName;
	public string $photoItemName;

	/**
	 * @generate-create-func
	 */
	public static function create(int $actorUniqueId, string $photoName, string $photoItemName) : self{
		$result = new self;
		$result->actorUniqueId = $actorUniqueId;
		$result->photoName = $photoName;
		$result->photoItemName = $photoItemName;
		return $result;
	}

	public function getActorUniqueId() : int{ return $this->actorUniqueId; }

	public function getPhotoName() : string{ return $this->photoName; }

	public function getPhotoItemName() : string{ return $this->photoItemName; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCreatePhoto($this);
	}
}
