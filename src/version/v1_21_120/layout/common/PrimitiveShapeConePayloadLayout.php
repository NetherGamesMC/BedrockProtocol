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

namespace pocketmine\network\mcpe\protocol\version\v1_21_120\layout\common;

use pocketmine\math\Vector2;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeConePayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapeConePayload>
 */
class PrimitiveShapeConePayloadLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeConePayload{
		$radii = $d->vector2($source->getRadii());
		$height = $d->floatLE($source->getHeight());
		$segments = $d->unsignedByte($source->getSegments());

		return new PrimitiveShapeConePayload($radii, $height, $segments);
	}

	protected function createBlank() : PrimitiveShapeConePayload{
		return new PrimitiveShapeConePayload(new Vector2(0, 0), 0.0, 0);
	}
}
