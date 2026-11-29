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
use pocketmine\network\mcpe\protocol\types\PackSetting;
use Ramsey\Uuid\UuidInterface;

#[DescribedFields]
class ServerboundPackSettingChangePacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_PACK_SETTING_CHANGE_PACKET;

	public UuidInterface $packId;
	public PackSetting $packSetting;

	/**
	 * @generate-create-func
	 */
	public static function create(UuidInterface $packId, PackSetting $packSetting) : self{
		$result = new self;
		$result->packId = $packId;
		$result->packSetting = $packSetting;
		return $result;
	}

	public function getPackId() : UuidInterface{ return $this->packId; }

	public function getPackSetting() : PackSetting{ return $this->packSetting; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleServerboundPackSettingChange($this);
	}
}
