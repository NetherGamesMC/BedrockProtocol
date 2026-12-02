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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeReplacementData;

/**
 * @phpstan-extends TypeLayout<BiomeReplacementData>
 */
class BiomeReplacementDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeReplacementData{
		$biome = $d->signedShortLE($source->getBiome());
		$dimension = $d->signedVarInt($source->getDimension());
		$targetBiomes = $d->list($source->getTargetBiomes(), static fn(PacketDescriber $d, ?int $v) : int => $d->signedShortLE($v));
		$amount = $d->floatLE($source->getAmount());
		$replacementIndex = $d->unsignedIntLE($source->getReplacementIndex());

		return new BiomeReplacementData($biome, $dimension, $targetBiomes, $amount, $replacementIndex);
	}

	protected function createBlank() : BiomeReplacementData{
		return new BiomeReplacementData(0, 0, [], 0.0, 0);
	}
}
