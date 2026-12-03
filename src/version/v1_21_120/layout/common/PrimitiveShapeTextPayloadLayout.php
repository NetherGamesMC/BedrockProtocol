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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeTextPayload;

/**
 * @phpstan-extends TypeLayout<PrimitiveShapeTextPayload>
 */
class PrimitiveShapeTextPayloadLayout extends TypeLayout{
	protected static function describeColor(PacketDescriber $d, ?Color $value) : Color{
		return $d->color($value);
	}

	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeTextPayload{
		$text = $d->string($source->getText());
		$useRotation = $d->bool($source->useRotation());
		$backgroundColor = $d->optional($source->getBackgroundColor(), self::describeColor(...));
		$lineGapHeight = 0.0;
		$depthTest = $d->bool($source->hasDepthTest());
		$showBackface = $d->bool($source->hasShowBackface());
		$showTextBackface = $d->bool($source->hasShowTextBackface());

		return new PrimitiveShapeTextPayload($text, $useRotation, $backgroundColor, $lineGapHeight, $depthTest, $showBackface, $showTextBackface);
	}

	protected function createBlank() : PrimitiveShapeTextPayload{
		return new PrimitiveShapeTextPayload('', false, null, 0.0, true, true, true);
	}
}
