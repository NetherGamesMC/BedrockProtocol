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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeEllipsoidPayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapeEllipsoidPayload>
 */
class PrimitiveShapeEllipsoidPayloadLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeEllipsoidPayload{
		$radii = $d->vector3($source->getRadii());
		$segmentsPerAxis = $d->unsignedByte($source->getSegmentsPerAxis());

		return new PrimitiveShapeEllipsoidPayload($radii, $segmentsPerAxis);
	}

	protected function createBlank() : PrimitiveShapeEllipsoidPayload{
		return new PrimitiveShapeEllipsoidPayload(new Vector3(0, 0, 0), 0);
	}
}
