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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\DisconnectPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\version\v1_21_20\layout\DisconnectLayout as Previous;

#[DescribesPacket(DisconnectPacket::class)]
class DisconnectLayout extends Previous{

	protected function describeType(PacketDescriber $d, DisconnectPacket $p) : int{
		return $d->unsignedVarInt(self::hasNoMessage($p) ? 1 : 0);
	}
}
