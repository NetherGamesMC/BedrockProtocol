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
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeCoordinateData;
use pocketmine\network\mcpe\protocol\types\biome\chunkgen\BiomeScatterParamData;

/**
 * @phpstan-extends TypeLayout<BiomeScatterParamData>
 */
class BiomeScatterParamDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : BiomeScatterParamData{
		$coordinates = $d->list($source->getCoordinates(), static fn(PacketDescriber $d, ?BiomeCoordinateData $v) : BiomeCoordinateData => $d->object($v, $d->getLayouts()->biomeCoordinateData));
		$evalOrder = $d->signedVarInt($source->getEvalOrder());
		$chancePercentType = $d->signedVarInt($source->getChancePercentType());
		$chancePercent = $d->signedShortLE($source->getChancePercent());
		$chanceNumerator = $d->signedIntLE($source->getChanceNumerator());
		$chanceDenominator = $d->signedIntLE($source->getChanceDenominator());
		$iterationsType = $d->signedVarInt($source->getIterationsType());
		$iterations = $d->signedShortLE($source->getIterations());

		return new BiomeScatterParamData($coordinates, $evalOrder, $chancePercentType, $chancePercent, $chanceNumerator, $chanceDenominator, $iterationsType, $iterations);
	}

	protected function createBlank() : BiomeScatterParamData{
		return new BiomeScatterParamData([], 0, 0, 0, 0, 0, 0, 0);
	}
}
