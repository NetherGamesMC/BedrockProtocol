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
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreChange;

/**
 * @phpstan-extends TypeLayout<DataStoreChange>
 */
class DataStoreChangeLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DataStoreChange{
		$name = $d->string($source->getName());
		$property = $d->string($source->getProperty());
		$updateCount = $d->unsignedIntLE($source->getUpdateCount());
		$data = $d->nullableVariant($source->getData(), $d->getLayouts()->dynamicValue);

		return new DataStoreChange($name, $property, $updateCount, $data);
	}

	protected function createBlank() : DataStoreChange{
		return new DataStoreChange('', '', 0, null);
	}
}
