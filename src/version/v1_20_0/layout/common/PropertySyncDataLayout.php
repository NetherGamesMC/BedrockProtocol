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
use pocketmine\network\mcpe\protocol\types\entity\PropertySyncData;

/**
 * @phpstan-extends TypeLayout<PropertySyncData>
 */
class PropertySyncDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PropertySyncData{
		return new PropertySyncData(
			$d->map(
				$source->getIntProperties(),
				static fn(PacketDescriber $d, ?int $key) : int => $d->unsignedVarInt($key),
				static fn(PacketDescriber $d, ?int $value) : int => $d->signedVarInt($value)
			),
			$d->map(
				$source->getFloatProperties(),
				static fn(PacketDescriber $d, ?int $key) : int => $d->unsignedVarInt($key),
				static fn(PacketDescriber $d, ?float $value) : float => $d->floatLE($value)
			)
		);
	}

	protected function createBlank() : PropertySyncData{
		return new PropertySyncData([], []);
	}
}
