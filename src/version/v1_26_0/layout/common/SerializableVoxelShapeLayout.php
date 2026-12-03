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
use pocketmine\network\mcpe\protocol\types\SerializableVoxelShape;

/**
 * @phpstan-extends TypeLayout<SerializableVoxelShape>
 */
class SerializableVoxelShapeLayout extends TypeLayout{
	/**
	 * @param float[] $coordinates
	 * @phpstan-param list<float> $coordinates
	 * @return float[]
	 * @phpstan-return list<float>
	 */
	private function describeCoordinates(PacketDescriber $d, array $coordinates) : array{
		return $d->list($coordinates, static fn(PacketDescriber $d, ?float $value) : float => $d->floatLE($value), null, PHP_INT_MAX, 4);
	}

	public function describe(PacketDescriber $d, object $source) : SerializableVoxelShape{
		$cells = $d->object($source->getCells(), $d->getLayouts()->serializableVoxelCells);
		$xCoordinates = $this->describeCoordinates($d, $source->getXCoordinates());
		$yCoordinates = $this->describeCoordinates($d, $source->getYCoordinates());
		$zCoordinates = $this->describeCoordinates($d, $source->getZCoordinates());

		return new SerializableVoxelShape($cells, $xCoordinates, $yCoordinates, $zCoordinates);
	}

	protected function createBlank() : SerializableVoxelShape{
		return new SerializableVoxelShape(new SerializableVoxelCells(0, 0, 0, []), [], [], []);
	}
}
