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
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeArrowPayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapeArrowPayload>
 */
class PrimitiveShapeArrowPayloadLayout extends TypeLayout{
	private static function describeFloat(PacketDescriber $d, ?float $value) : float{
		return $d->floatLE($value);
	}

	private static function describeByte(PacketDescriber $d, ?int $value) : int{
		return $d->unsignedByte($value);
	}

	private static function describeVector3(PacketDescriber $d, ?Vector3 $value) : Vector3{
		return $d->vector3($value);
	}

	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeArrowPayload{
		$lineEndLocation = $d->optional($source->getLineEndLocation(), self::describeVector3(...));
		$arrowHeadLength = $d->optional($source->getArrowHeadLength(), self::describeFloat(...));
		$arrowHeadRadius = $d->optional($source->getArrowHeadRadius(), self::describeFloat(...));
		$segments = $d->optional($source->getSegments(), self::describeByte(...));

		return new PrimitiveShapeArrowPayload($lineEndLocation, $arrowHeadLength, $arrowHeadRadius, $segments);
	}

	protected function createBlank() : PrimitiveShapeArrowPayload{
		return new PrimitiveShapeArrowPayload(null, null, null, null);
	}
}
