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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\SerializableVoxelCells;

/**
 * @phpstan-extends TypeLayout<SerializableVoxelCells>
 */
class SerializableVoxelCellsLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : SerializableVoxelCells{
		$xSize = $d->unsignedByte($source->getXSize());
		$ySize = $d->unsignedByte($source->getYSize());
		$zSize = $d->unsignedByte($source->getZSize());
		$storage = $d->list($source->getStorage(), static fn(PacketDescriber $d, ?int $value) : int => $d->unsignedByte($value));

		return new SerializableVoxelCells($xSize, $ySize, $zSize, $storage);
	}

	protected function createBlank() : SerializableVoxelCells{
		return new SerializableVoxelCells(0, 0, 0, []);
	}
}
