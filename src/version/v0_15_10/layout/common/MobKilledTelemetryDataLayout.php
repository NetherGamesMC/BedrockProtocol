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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\telemetry\MobKilledTelemetryData;

/**
 * @phpstan-extends TypeLayout<MobKilledTelemetryData>
 */
final class MobKilledTelemetryDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : MobKilledTelemetryData{
		return new MobKilledTelemetryData(
			$d->signedLongBE($source->instigatorUniqueId),
			$d->signedLongBE($source->killedUniqueId),
			$d->signedIntBE($source->damageCause)
		);
	}

	protected function createBlank() : MobKilledTelemetryData{
		return new MobKilledTelemetryData(0, 0, 0);
	}
}
