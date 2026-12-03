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
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValue;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueMap;

/**
 * @phpstan-extends TypeLayout<DynamicValueMap>
 */
class DynamicValueMapLayout extends TypeLayout{
	private function describeValue(PacketDescriber $d, ?DynamicValue $value) : ?DynamicValue{
		return $d->nullableVariant($value, $d->getLayouts()->dynamicValue);
	}

	public function describe(PacketDescriber $d, object $source) : DynamicValueMap{
		return new DynamicValueMap($d->map($source->getValue(), static fn(PacketDescriber $d, ?string $key) : string => $d->string($key), $this->describeValue(...), null, PHP_INT_MAX, 5));
	}

	protected function createBlank() : DynamicValueMap{
		return new DynamicValueMap([]);
	}
}
