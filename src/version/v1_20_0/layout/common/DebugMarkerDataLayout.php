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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\color\Color;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\DebugMarkerData;

/**
 * @phpstan-extends TypeLayout<DebugMarkerData>
 */
class DebugMarkerDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DebugMarkerData{
		$text = $d->string($source->getText());
		$position = $d->vector3($source->getPosition());
		$color = $d->color($source->getColor());
		$durationMillis = $d->unsignedLongLE($source->getDurationMillis());

		return new DebugMarkerData($text, $position, $color, $durationMillis);
	}

	protected function createBlank() : DebugMarkerData{
		return new DebugMarkerData('', new Vector3(0, 0, 0), new Color(0, 0, 0, 0), 0);
	}
}
