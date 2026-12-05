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
class AdventureSettingsPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::ADVENTURE_SETTINGS_PACKET;

	public const FLAG_WORLD_IMMUTABLE = 0x01;
	public const FLAG_AUTO_JUMP = 0x40;
	public const FLAG_ALLOW_FLIGHT = 0x80;
	public const FLAG_NO_CLIP = 0x100;
	public const PERMISSION_LEVEL_DEFAULT = 2;

	public int $flags;
	public int $userPermission;
	public int $globalPermission;

	public static function create(int $flags, int $userPermission, int $globalPermission) : self{
		$result = new self;
		$result->flags = $flags;
		$result->userPermission = $userPermission;
		$result->globalPermission = $globalPermission;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleAdventureSettings($this);
	}
}
