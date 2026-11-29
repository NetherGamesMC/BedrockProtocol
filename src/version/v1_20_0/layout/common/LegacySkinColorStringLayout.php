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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use function hexdec;
use function is_int;
use function preg_match;
use function sprintf;

/**
 * @phpstan-extends TypeLayout<Color>
 */
class LegacySkinColorStringLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : Color{
		$color = $d->string($source->toARGB() === 0 ? '' : sprintf('#%08x', $source->toARGB()));

		return preg_match('/^#([a-fA-F0-9]{1,8})$/', $color, $matches) === 1 && is_int($argb = hexdec($matches[1])) ? Color::fromARGB($argb) : new Color(0, 0, 0, 0);
	}

	protected function createBlank() : Color{
		return new Color(0, 0, 0, 0);
	}
}
