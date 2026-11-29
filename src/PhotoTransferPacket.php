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
class PhotoTransferPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::PHOTO_TRANSFER_PACKET;

	public string $photoName;
	public string $photoData;
	public string $bookId;
	public int $type;
	public int $sourceType;
	public int $ownerActorUniqueId;
	public string $newPhotoName;

	public const PHOTO_NAME_EXTENSION = '.jpeg';
	public const PHOTO_NAME_EXTENSION_LENGTH = 5;
	public const MAX_PHOTO_DATA_SIZE = 20 * 1024 * 1024;

	/**
	 * @generate-create-func
	 */
	public static function create(
		string $photoName,
		string $photoData,
		string $bookId,
		int $type,
		int $sourceType,
		int $ownerActorUniqueId,
		string $newPhotoName,
	) : self{
		$result = new self;
		$result->photoName = $photoName;
		$result->photoData = $photoData;
		$result->bookId = $bookId;
		$result->type = $type;
		$result->sourceType = $sourceType;
		$result->ownerActorUniqueId = $ownerActorUniqueId;
		$result->newPhotoName = $newPhotoName;
		return $result;
	}

	public function getPhotoName() : string{ return $this->photoName; }

	public function getPhotoData() : string{ return $this->photoData; }

	public function getBookId() : string{ return $this->bookId; }

	public function getType() : int{ return $this->type; }

	public function getSourceType() : int{ return $this->sourceType; }

	public function getOwnerActorUniqueId() : int{ return $this->ownerActorUniqueId; }

	public function getNewPhotoName() : string{ return $this->newPhotoName; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handlePhotoTransfer($this);
	}
}
