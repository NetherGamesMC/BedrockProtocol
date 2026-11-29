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
class RecordStartedPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::RECORD_STARTED_PACKET;

	public BlockPosition $blockPosition;
	public int $serverSoundHandle;

	/**
	 * @generate-create-func
	 */
	public static function create(BlockPosition $blockPosition, int $serverSoundHandle) : self{
		$result = new self;
		$result->blockPosition = $blockPosition;
		$result->serverSoundHandle = $serverSoundHandle;
		return $result;
	}

	public function getBlockPosition() : BlockPosition{ return $this->blockPosition; }

	public function getServerSoundHandle() : int{ return $this->serverSoundHandle; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleRecordStarted($this);
	}
}
