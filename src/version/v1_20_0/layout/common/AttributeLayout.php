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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\entity\Attribute;

/**
 * @phpstan-extends TypeLayout<Attribute>
 */
class AttributeLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : Attribute{
		$id = $d->string($source->getId());
		$min = $d->floatLE($source->getMin());
		$current = $d->floatLE($source->getCurrent());
		$max = $d->floatLE($source->getMax());

		return new Attribute($id, $min, $max, $current);
	}

	protected function createBlank() : Attribute{
		return new Attribute('', 0.0, 0.0, 0.0);
	}
}
