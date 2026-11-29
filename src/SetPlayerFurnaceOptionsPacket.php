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
use pocketmine\network\mcpe\protocol\types\furnace\FurnaceOptions;
use pocketmine\network\mcpe\protocol\types\furnace\FurnaceType;

#[DescribedFields]
final class SetPlayerFurnaceOptionsPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SET_PLAYER_FURNACE_OPTIONS_PACKET;

	public FurnaceType $furnaceType;
	public FurnaceOptions $furnaceOptions;

	/**
	 * @generate-create-func
	 */
	public static function create(FurnaceType $furnaceType, FurnaceOptions $furnaceOptions) : self{
		$result = new self;
		$result->furnaceType = $furnaceType;
		$result->furnaceOptions = $furnaceOptions;
		return $result;
	}

	public function getFurnaceType() : FurnaceType{ return $this->furnaceType; }

	public function getFurnaceOptions() : FurnaceOptions{ return $this->furnaceOptions; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleSetPlayerFurnaceOptions($this);
	}
}
