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
use pocketmine\network\mcpe\protocol\types\BlockPosition;

#[DescribedFields]
class BlockPickRequestPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::BLOCK_PICK_REQUEST_PACKET;

	public BlockPosition $blockPosition;
	public bool $addUserData = false;
	public int $hotbarSlot;

	/**
	 * @generate-create-func
	 */
	public static function create(BlockPosition $blockPosition, bool $addUserData, int $hotbarSlot) : self{
		$result = new self;
		$result->blockPosition = $blockPosition;
		$result->addUserData = $addUserData;
		$result->hotbarSlot = $hotbarSlot;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleBlockPickRequest($this);
	}
}
