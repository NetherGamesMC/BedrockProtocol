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

namespace pocketmine\network\mcpe\protocol\version\v1_21_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\DisconnectPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_40\layout\DisconnectLayout as Previous;

#[DescribesPacket(DisconnectPacket::class)]
class DisconnectLayout extends Previous{

	protected function describeMessages(PacketDescriber $d, DisconnectPacket $p) : void{
		$p->message = $d->string($p->message ?? '');
		$p->filteredMessage = $d->string($p->filteredMessage ?? '');
	}
}
