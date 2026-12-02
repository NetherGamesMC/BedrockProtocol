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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeConsolidatedFeatureData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeScatterParamData;

/**
 * @phpstan-extends TypeLayout<BiomeConsolidatedFeatureData>
 */
class BiomeConsolidatedFeatureDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeConsolidatedFeatureData{
		$scatter = $d->object($source->getScatter(), $d->getLayouts()->biomeScatterParamData);
		$feature = $d->signedShortLE($source->getFeature());
		$identifier = $d->signedShortLE($source->getIdentifier());
		$pass = $d->signedShortLE($source->getPass());
		$useInternal = $d->bool($source->canUseInternal());

		return new BiomeConsolidatedFeatureData($scatter, $feature, $identifier, $pass, $useInternal);
	}

	protected function createBlank() : BiomeConsolidatedFeatureData{
		return new BiomeConsolidatedFeatureData(new BiomeScatterParamData([], 0, 0, 0, 0, 0, 0, 0), 0, 0, 0, false);
	}
}
