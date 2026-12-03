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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreUpdate;
use pocketmine\network\mcpe\protocol\version\v1_21_130\layout\common\DataStoreUpdateLayout as Root;

#[OverridesLayout(Root::class)]
class DataStoreUpdateLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : DataStoreUpdate{
		$name = $d->string($source->getName());
		$property = $d->string($source->getProperty());
		$path = $d->string($source->getPath());
		$data = $d->variant($source->getData(), $d->getLayouts()->dataStoreUpdateValue);
		$updateCount = $d->unsignedIntLE($source->getUpdateCount());
		$pathUpdateCount = $d->unsignedIntLE($source->getPathUpdateCount());

		return new DataStoreUpdate($name, $property, $path, $data, $updateCount, $pathUpdateCount);
	}
}
