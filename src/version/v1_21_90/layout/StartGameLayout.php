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

namespace pocketmine\network\mcpe\protocol\version\v1_21_90\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\ServerTelemetryData;
use pocketmine\network\mcpe\protocol\version\v1_21_60\layout\StartGameLayout as Previous;

#[DescribesPacket(StartGamePacket::class)]
class StartGameLayout extends Previous{

	protected function describeTelemetryStrings(PacketDescriber $d, ?ServerTelemetryData $data) : ServerTelemetryData{
		$serverId = $d->string($data?->getServerId());
		$worldId = $d->string($data?->getWorldId());
		$scenarioId = $d->string($data?->getScenarioId());
		$ownerId = $d->string($data?->getOwnerId());

		return new ServerTelemetryData($serverId, $scenarioId, $worldId, $ownerId);
	}
}
