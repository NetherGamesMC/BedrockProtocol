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

namespace pocketmine\network\mcpe\protocol\version\v1_21_130\layout\common;

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\DebugMarkerData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\DebugMarkerDataLayout as Root;

#[OverridesLayout(Root::class)]
class DebugMarkerDataLayout extends Root{
	/**
	 * @param float[]|null $channels
	 * @phpstan-param array{float, float, float, float}|null $channels
	 * @return float[]
	 * @phpstan-return array{float, float, float, float}
	 */
	private static function describeChannels(PacketDescriber $d, ?array $channels) : array{
		return [$d->floatLE($channels[0] ?? null), $d->floatLE($channels[1] ?? null), $d->floatLE($channels[2] ?? null), $d->floatLE($channels[3] ?? null)];
	}

	/**
	 * @param float[] $channels
	 * @phpstan-param array{float, float, float, float} $channels
	 */
	private static function colorFromChannels(array $channels) : Color{
		return new Color((int) ($channels[0] * 255), (int) ($channels[1] * 255), (int) ($channels[2] * 255), (int) ($channels[3] * 255));
	}

	/**
	 * @return float[]
	 * @phpstan-return array{float, float, float, float}
	 */
	private static function colorToChannels(Color $color) : array{
		return [$color->getR() / 255, $color->getG() / 255, $color->getB() / 255, $color->getA() / 255];
	}

	public function describe(PacketDescriber $d, object $source) : DebugMarkerData{
		$text = $d->string($source->getText());
		$position = $d->vector3($source->getPosition());
		$color = $d->mapped($source->getColor(), self::describeChannels(...), self::colorFromChannels(...), self::colorToChannels(...));
		$durationMillis = $d->unsignedLongLE($source->getDurationMillis());

		return new DebugMarkerData($text, $position, $color, $durationMillis);
	}
}
