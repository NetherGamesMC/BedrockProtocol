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
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreUpdate;
use pocketmine\network\mcpe\protocol\types\ddui\update\BoolDataStoreUpdateValue;

/**
 * @phpstan-extends TypeLayout<DataStoreUpdate>
 */
class DataStoreUpdateLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DataStoreUpdate{
		$name = $d->string($source->getName());
		$property = $d->string($source->getProperty());
		$path = $d->string($source->getPath());
		$data = $d->variant($source->getData(), $d->getLayouts()->dataStoreUpdateValue);
		$updateCount = $d->unsignedIntLE($source->getUpdateCount());
		$pathUpdateCount = -1;

		return new DataStoreUpdate($name, $property, $path, $data, $updateCount, $pathUpdateCount);
	}

	protected function createBlank() : DataStoreUpdate{
		return new DataStoreUpdate('', '', '', new BoolDataStoreUpdateValue(false), 0, -1);
	}
}
