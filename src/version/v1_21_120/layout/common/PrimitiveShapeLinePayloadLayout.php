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
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeLinePayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapeLinePayload>
 */
class PrimitiveShapeLinePayloadLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeLinePayload{
		$lineEndLocation = $d->vector3($source->getLineEndLocation());

		return new PrimitiveShapeLinePayload($lineEndLocation);
	}

	protected function createBlank() : PrimitiveShapeLinePayload{
		return new PrimitiveShapeLinePayload(new Vector3(0, 0, 0));
	}
}
