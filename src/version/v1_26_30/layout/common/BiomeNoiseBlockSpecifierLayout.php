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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeNoiseBlockSpecifier;
use pocketmine\network\mcpe\protocol\version\v1_21_80\layout\common\BiomeNoiseBlockSpecifierLayout as Root;

#[OverridesLayout(Root::class)]
class BiomeNoiseBlockSpecifierLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : BiomeNoiseBlockSpecifier{
		$noise = $d->string($source->getNoise());
		$threshold = $d->floatLE($source->getThreshold());
		$min = $d->floatLE($source->getMin());
		$max = $d->floatLE($source->getMax());
		$block = $d->unsignedIntLE($source->getBlock());

		return new BiomeNoiseBlockSpecifier($noise, $threshold, $min, $max, $block);
	}
}
