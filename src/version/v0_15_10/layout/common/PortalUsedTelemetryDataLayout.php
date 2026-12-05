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
use pocketmine\network\mcpe\protocol\types\telemetry\PortalUsedTelemetryData;

/**
 * @phpstan-extends TypeLayout<PortalUsedTelemetryData>
 */
final class PortalUsedTelemetryDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PortalUsedTelemetryData{
		return new PortalUsedTelemetryData(
			$d->signedIntBE($source->fromDimensionId),
			$d->signedIntBE($source->toDimensionId)
		);
	}

	protected function createBlank() : PortalUsedTelemetryData{
		return new PortalUsedTelemetryData(0, 0);
	}
}
