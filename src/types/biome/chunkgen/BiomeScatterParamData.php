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

namespace pocketmine\network\mcpe\protocol\types\biome\chunkgen;

final class BiomeScatterParamData{

	/**
	 *  * @param BiomeCoordinateData[] $coordinates
	 * @phpstan-param list<BiomeCoordinateData> $coordinates
	 */
	public function __construct(
		private array $coordinates,
		private int $evalOrder,
		private int $chancePercentType,
		private int $chancePercent,
		private int $chanceNumerator,
		private int $chanceDenominator,
		private int $iterationsType,
		private int $iterations,
	){}

	/**
	 * @return BiomeCoordinateData[]
	 * @phpstan-return list<BiomeCoordinateData>
	 */
	public function getCoordinates() : array{ return $this->coordinates; }

	public function getEvalOrder() : int{ return $this->evalOrder; }

	public function getChancePercentType() : int{ return $this->chancePercentType; }

	public function getChancePercent() : int{ return $this->chancePercent; }

	public function getChanceNumerator() : int{ return $this->chanceNumerator; }

	public function getChanceDenominator() : int{ return $this->chanceDenominator; }

	public function getIterationsType() : int{ return $this->iterationsType; }

	public function getIterations() : int{ return $this->iterations; }
}
