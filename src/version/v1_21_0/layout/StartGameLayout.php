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

namespace pocketmine\network\mcpe\protocol\version\v1_21_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\ServerTelemetryData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\StartGameLayout as Previous;

#[DescribesPacket(StartGamePacket::class)]
class StartGameLayout extends Previous{

	protected function describeLevelTelemetry(PacketDescriber $d, StartGamePacket $p) : void{
		$p->serverTelemetryData = $this->describeTelemetryStrings($d, $p->serverTelemetryData ?? null);
	}

	protected function describeTelemetryStrings(PacketDescriber $d, ?ServerTelemetryData $data) : ServerTelemetryData{
		$serverId = $d->string($data?->getServerId());
		$worldId = $d->string($data?->getWorldId());
		$scenarioId = $d->string($data?->getScenarioId());

		return new ServerTelemetryData($serverId, $scenarioId, $worldId, "");
	}
}
