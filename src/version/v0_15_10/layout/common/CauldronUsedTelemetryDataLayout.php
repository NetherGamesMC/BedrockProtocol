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
use pocketmine\network\mcpe\protocol\types\telemetry\CauldronUsedTelemetryData;

/**
 * @phpstan-extends TypeLayout<CauldronUsedTelemetryData>
 */
final class CauldronUsedTelemetryDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : CauldronUsedTelemetryData{
		return new CauldronUsedTelemetryData(
			$d->signedIntBE($source->contentsColor),
			$d->signedShortBE($source->contentsType),
			$d->signedShortBE($source->fillLevel)
		);
	}

	protected function createBlank() : CauldronUsedTelemetryData{
		return new CauldronUsedTelemetryData(0, 0, 0);
	}
}
