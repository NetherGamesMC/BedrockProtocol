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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapePyramidPayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapePyramidPayload>
 */
class PrimitiveShapePyramidPayloadLayout extends TypeLayout{
	private static function describeFloat(PacketDescriber $d, ?float $value) : float{
		return $d->floatLE($value);
	}

	public function describe(PacketDescriber $d, object $source) : PrimitiveShapePyramidPayload{
		$width = $d->floatLE($source->getWidth());
		$depth = $d->optional($source->getDepth(), self::describeFloat(...));
		$height = $d->floatLE($source->getHeight());

		return new PrimitiveShapePyramidPayload($width, $depth, $height);
	}

	protected function createBlank() : PrimitiveShapePyramidPayload{
		return new PrimitiveShapePyramidPayload(0.0, null, 0.0);
	}
}
