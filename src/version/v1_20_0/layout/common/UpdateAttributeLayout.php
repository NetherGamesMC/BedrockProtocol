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
use pocketmine\network\mcpe\protocol\types\entity\AttributeModifier;
use pocketmine\network\mcpe\protocol\types\entity\UpdateAttribute;

/**
 * @phpstan-extends TypeLayout<UpdateAttribute>
 */
class UpdateAttributeLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : UpdateAttribute{
		$min = $d->floatLE($source->getMin());
		$max = $d->floatLE($source->getMax());
		$current = $d->floatLE($source->getCurrent());
		$default = $d->floatLE($source->getDefault());
		$id = $d->string($source->getId());
		$modifiers = $this->describeModifiers($d, $source->getModifiers());

		return new UpdateAttribute($id, $min, $max, $current, $min, $max, $default, $modifiers);
	}

	/**
	 * @param AttributeModifier[] $modifiers
	 * @phpstan-param list<AttributeModifier> $modifiers
	 * @return AttributeModifier[]
	 * @phpstan-return list<AttributeModifier>
	 */
	protected function describeModifiers(PacketDescriber $d, array $modifiers) : array{
		return $d->list($modifiers, static fn(PacketDescriber $d, ?AttributeModifier $modifier) : AttributeModifier => $d->object($modifier, $d->getLayouts()->attributeModifier));
	}

	protected function createBlank() : UpdateAttribute{
		return new UpdateAttribute('', 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, []);
	}
}
