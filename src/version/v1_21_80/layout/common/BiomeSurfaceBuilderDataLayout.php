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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeCappedSurfaceData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeMesaSurfaceData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeNoiseGradientSurfaceData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceBuilderData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeSurfaceMaterialData;

/**
 * @phpstan-extends TypeLayout<BiomeSurfaceBuilderData>
 */
class BiomeSurfaceBuilderDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeSurfaceBuilderData{
		$surfaceMaterial = $d->optional($source->getSurfaceMaterial(), static fn(PacketDescriber $d, ?BiomeSurfaceMaterialData $v) : BiomeSurfaceMaterialData => $d->object($v, $d->getLayouts()->biomeSurfaceMaterialData));
		$defaultOverworldSurface = $d->bool($source->hasDefaultOverworldSurface());
		$swampSurface = $d->bool($source->hasSwampSurface());
		$frozenOceanSurface = $d->bool($source->hasFrozenOceanSurface());
		$theEndSurface = $d->bool($source->hasTheEndSurface());
		$mesaSurface = $d->optional($source->getMesaSurface(), static fn(PacketDescriber $d, ?BiomeMesaSurfaceData $v) : BiomeMesaSurfaceData => $d->object($v, $d->getLayouts()->biomeMesaSurfaceData));
		$cappedSurface = $d->optional($source->getCappedSurface(), static fn(PacketDescriber $d, ?BiomeCappedSurfaceData $v) : BiomeCappedSurfaceData => $d->object($v, $d->getLayouts()->biomeCappedSurfaceData));
		$noiseGradientSurface = $d->optional($source->getNoiseGradientSurface(), static fn(PacketDescriber $d, ?BiomeNoiseGradientSurfaceData $v) : BiomeNoiseGradientSurfaceData => $d->object($v, $d->getLayouts()->biomeNoiseGradientSurfaceData));

		return new BiomeSurfaceBuilderData($surfaceMaterial, $defaultOverworldSurface, $swampSurface, $frozenOceanSurface, $theEndSurface, $mesaSurface, $cappedSurface, $noiseGradientSurface);
	}

	protected function createBlank() : BiomeSurfaceBuilderData{
		return new BiomeSurfaceBuilderData(null, false, false, false, false, null, null, null);
	}
}
