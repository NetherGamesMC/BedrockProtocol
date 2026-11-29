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
class TickSyncPacket extends DataPacket implements ClientboundPacket, ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::TICK_SYNC_PACKET;

	public int $clientSendTime;
	public int $serverReceiveTime;

	/**
	 * @generate-create-func
	 */
	private static function create(int $clientSendTime, int $serverReceiveTime) : self{
		$result = new self;
		$result->clientSendTime = $clientSendTime;
		$result->serverReceiveTime = $serverReceiveTime;
		return $result;
	}

	public static function request(int $clientTime) : self{
		return self::create($clientTime, 0 /* useless, but always written anyway */);
	}

	public static function response(int $clientSendTime, int $serverReceiveTime) : self{
		return self::create($clientSendTime, $serverReceiveTime);
	}

	public function getClientSendTime() : int{
		return $this->clientSendTime;
	}

	public function getServerReceiveTime() : int{
		return $this->serverReceiveTime;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleTickSync($this);
	}
}
