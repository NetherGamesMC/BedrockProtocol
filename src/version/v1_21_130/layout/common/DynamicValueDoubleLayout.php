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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueDouble;

/**
 * @phpstan-extends TypeLayout<DynamicValueDouble>
 */
class DynamicValueDoubleLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DynamicValueDouble{
		return new DynamicValueDouble($d->doubleLE($source->getValue()));
	}

	protected function createBlank() : DynamicValueDouble{
		return new DynamicValueDouble(0.0);
	}
}
