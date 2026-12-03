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
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeCylinderPayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapeCylinderPayload>
 */
class PrimitiveShapeCylinderPayloadLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeCylinderPayload{
		$radiusX = $d->vector2($source->getRadiusX());
		$radiusZ = $d->vector2($source->getRadiusZ());
		$height = $d->floatLE($source->getHeight());
		$segments = $d->unsignedByte($source->getSegments());

		return new PrimitiveShapeCylinderPayload($radiusX, $radiusZ, $height, $segments);
	}

	protected function createBlank() : PrimitiveShapeCylinderPayload{
		return new PrimitiveShapeCylinderPayload(new Vector2(0, 0), new Vector2(0, 0), 0.0, 0);
	}
}
