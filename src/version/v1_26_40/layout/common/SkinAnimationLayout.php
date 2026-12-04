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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\skin\SkinAnimation;
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\SkinAnimationLayout as Root;

/**
 * @phpstan-extends TypeLayout<SkinAnimation>
 */
#[OverridesLayout(Root::class)]
class SkinAnimationLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : SkinAnimation{
		$image = $d->object($source->getImage(), $d->getLayouts()->skinImage);
		$type = $d->unsignedVarInt($source->getType());
		$frames = $d->floatLE($source->getFrames());
		$expressionType = $d->unsignedVarInt($source->getExpressionType());

		return new SkinAnimation($image, $type, $frames, $expressionType);
	}

	protected function createBlank() : SkinAnimation{
		return new SkinAnimation(new SkinImage(0, 0, ''), 0, 0.0, 0);
	}
}
