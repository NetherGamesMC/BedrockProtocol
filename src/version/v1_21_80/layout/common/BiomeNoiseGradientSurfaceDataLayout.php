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

namespace pocketmine\network\mcpe\protocol\version\v1_21_80\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeNoiseBlockSpecifier;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeNoiseGradientSurfaceData;

/**
 * @phpstan-extends TypeLayout<BiomeNoiseGradientSurfaceData>
 */
class BiomeNoiseGradientSurfaceDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeNoiseGradientSurfaceData{
		$nonReplaceableBlocks = $d->list($source->getNonReplaceableBlocks(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedIntLE($v));
		$gradientBlocks = $d->list($source->getGradientBlocks(), static fn(PacketDescriber $d, ?BiomeNoiseBlockSpecifier $v) : BiomeNoiseBlockSpecifier => $d->object($v, $d->getLayouts()->biomeNoiseBlockSpecifier));
		$noiseSeed = $d->string($source->getNoiseSeed());
		$firstOctave = $d->unsignedIntLE($source->getFirstOctave());
		$amplitudes = $d->list($source->getAmplitudes(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));

		return new BiomeNoiseGradientSurfaceData($nonReplaceableBlocks, $gradientBlocks, $noiseSeed, $firstOctave, $amplitudes);
	}

	protected function createBlank() : BiomeNoiseGradientSurfaceData{
		return new BiomeNoiseGradientSurfaceData([], [], '', 0, []);
	}
}
