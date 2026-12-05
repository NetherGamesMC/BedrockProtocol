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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\DimensionData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\DimensionDefinitionLayout as Root;

#[OverridesLayout(Root::class)]
class DimensionDefinitionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : DimensionData{
		$minimumY = $d->signedVarInt($source->getMinimumY());
		$heightRange = $d->signedVarInt($source->getHeightRange());
		$generator = $d->signedVarInt($source->getGenerator());
		$dimensionType = $d->signedVarInt($source->getDimensionType());
		$packId = $d->uuid($source->getPackId());
		$defaultBiome = $d->string($source->getDefaultBiome());
		$cloudHeight = $d->signedVarInt($source->getCloudHeight());
		$renderClouds = $d->bool($source->isRenderClouds());

		return new DimensionData($minimumY, $heightRange, $generator, $dimensionType, $packId, $defaultBiome, $cloudHeight, $renderClouds);
	}
}
