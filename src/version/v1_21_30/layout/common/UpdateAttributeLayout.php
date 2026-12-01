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

namespace pocketmine\network\mcpe\protocol\version\v1_21_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\entity\UpdateAttribute;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\UpdateAttributeLayout as Root;

#[OverridesLayout(Root::class)]
class UpdateAttributeLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : UpdateAttribute{
		$min = $d->floatLE($source->getMin());
		$max = $d->floatLE($source->getMax());
		$current = $d->floatLE($source->getCurrent());
		$defaultMin = $d->floatLE($source->getDefaultMin());
		$defaultMax = $d->floatLE($source->getDefaultMax());
		$default = $d->floatLE($source->getDefault());
		$id = $d->string($source->getId());
		$modifiers = $this->describeModifiers($d, $source->getModifiers());

		return new UpdateAttribute($id, $min, $max, $current, $defaultMin, $defaultMax, $default, $modifiers);
	}
}
