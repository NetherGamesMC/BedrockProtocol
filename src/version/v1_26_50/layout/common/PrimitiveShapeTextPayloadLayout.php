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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeTextPayload;
use pocketmine\network\mcpe\protocol\version\v1_21_120\layout\common\PrimitiveShapeTextPayloadLayout as Root;

#[OverridesLayout(Root::class)]
class PrimitiveShapeTextPayloadLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : PrimitiveShapeTextPayload{
		$text = $d->string($source->getText());
		$useRotation = $d->bool($source->useRotation());
		$backgroundColor = $d->optional($source->getBackgroundColor(), self::describeColor(...));
		$lineGapHeight = $d->floatLE($source->getLineGapHeight());
		$depthTest = $d->bool($source->hasDepthTest());
		$showBackface = $d->bool($source->hasShowBackface());
		$showTextBackface = $d->bool($source->hasShowTextBackface());

		return new PrimitiveShapeTextPayload($text, $useRotation, $backgroundColor, $lineGapHeight, $depthTest, $showBackface, $showTextBackface);
	}
}
