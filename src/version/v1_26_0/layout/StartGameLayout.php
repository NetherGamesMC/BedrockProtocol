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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\ServerJoinInformation;
use pocketmine\network\mcpe\protocol\version\v1_21_130\layout\StartGameLayout as Previous;

#[DescribesPacket(StartGamePacket::class)]
class StartGameLayout extends Previous{

	protected function describeLevelTelemetry(PacketDescriber $d, StartGamePacket $p) : void{
	}

	protected function describeServerInfo(PacketDescriber $d, StartGamePacket $p) : void{
		$this->describeLoggingChat($d, $p);
		$p->serverJoinInformation = $d->optional($p->serverJoinInformation, static fn(PacketDescriber $d, ?ServerJoinInformation $info) : ServerJoinInformation => $d->object($info, $d->getLayouts()->serverJoinInformation));
		$p->serverTelemetryData = $d->object($p->serverTelemetryData ?? null, $d->getLayouts()->serverTelemetryData);
	}

	protected function describeLoggingChat(PacketDescriber $d, StartGamePacket $p) : void{
	}
}
