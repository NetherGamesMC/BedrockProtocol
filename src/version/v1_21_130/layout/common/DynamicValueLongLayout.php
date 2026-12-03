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
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueLong;

/**
 * @phpstan-extends TypeLayout<DynamicValueLong>
 */
class DynamicValueLongLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DynamicValueLong{
		return new DynamicValueLong($d->signedLongLE($source->getValue()));
	}

	protected function createBlank() : DynamicValueLong{
		return new DynamicValueLong(0);
	}
}
