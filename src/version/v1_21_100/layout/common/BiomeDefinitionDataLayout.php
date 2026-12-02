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

namespace pocketmine\network\mcpe\protocol\version\v1_21_100\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\biome\BiomeDefinitionData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeDefinitionChunkGenData;
use pocketmine\network\mcpe\protocol\version\v1_21_80\layout\common\BiomeDefinitionDataLayout as Root;

#[OverridesLayout(Root::class)]
class BiomeDefinitionDataLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : BiomeDefinitionData{
		$nameIndex = $d->unsignedShortLE($source->getNameIndex());
		$id = $d->unsignedShortLE($source->getId());
		$temperature = $d->floatLE($source->getTemperature());
		$downfall = $d->floatLE($source->getDownfall());
		$redSporeDensity = $d->floatLE($source->getRedSporeDensity());
		$blueSporeDensity = $d->floatLE($source->getBlueSporeDensity());
		$ashDensity = $d->floatLE($source->getAshDensity());
		$whiteAshDensity = $d->floatLE($source->getWhiteAshDensity());
		$depth = $d->floatLE($source->getDepth());
		$scale = $d->floatLE($source->getScale());
		$mapWaterColor = $d->color($source->getMapWaterColor());
		$rain = $d->bool($source->hasRain());
		$tagIndexes = $d->optional($source->getTagIndexes(), static fn(PacketDescriber $d, ?array $tags) : array => $d->list($tags, static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedShortLE($v)));
		$chunkGenData = $d->optional($source->getChunkGenData(), static fn(PacketDescriber $d, ?BiomeDefinitionChunkGenData $v) : BiomeDefinitionChunkGenData => $d->object($v, $d->getLayouts()->biomeDefinitionChunkGenData));

		return new BiomeDefinitionData($nameIndex, $id, $temperature, $downfall, $redSporeDensity, $blueSporeDensity, $ashDensity, $whiteAshDensity, 0.0, $depth, $scale, $mapWaterColor, $rain, $tagIndexes, $chunkGenData);
	}
}
