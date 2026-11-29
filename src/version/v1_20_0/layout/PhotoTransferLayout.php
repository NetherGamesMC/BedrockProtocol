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
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PhotoTransferPacket;
use Ramsey\Uuid\Uuid;
use function str_ends_with;
use function substr;

/**
 * @phpstan-extends PacketLayout<PhotoTransferPacket>
 */
#[DescribesPacket(PhotoTransferPacket::class, id: PhotoTransferPacket::NETWORK_ID)]
class PhotoTransferLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->photoName = $d->string($p->photoName ?? null);
		if(!str_ends_with($p->photoName, PhotoTransferPacket::PHOTO_NAME_EXTENSION) || !Uuid::isValid(substr($p->photoName, 0, -PhotoTransferPacket::PHOTO_NAME_EXTENSION_LENGTH))){
			throw new InvalidPacketDataException("Invalid photo name: '$p->photoName'. Must be a UUID followed by " . PhotoTransferPacket::PHOTO_NAME_EXTENSION);
		}
		$p->photoData = $d->string($p->photoData ?? null, max: PhotoTransferPacket::MAX_PHOTO_DATA_SIZE);
		$p->bookId = $d->string($p->bookId ?? null);
		$p->type = $d->unsignedByte($p->type ?? null);
		$p->sourceType = $d->unsignedByte($p->sourceType ?? null);
		$p->ownerActorUniqueId = $d->signedLongLE($p->ownerActorUniqueId ?? null);
		$p->newPhotoName = $d->string($p->newPhotoName ?? null);
	}
}
