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

namespace pocketmine\network\mcpe\protocol\types;

final class SerializableVoxelShape{

	/**
	 * @param float[] $xCoordinates
	 * @param float[] $yCoordinates
	 * @param float[] $zCoordinates
	 * @phpstan-param list<float> $xCoordinates
	 * @phpstan-param list<float> $yCoordinates
	 * @phpstan-param list<float> $zCoordinates
	 */
	public function __construct(
		private SerializableVoxelCells $cells,
		private array $xCoordinates,
		private array $yCoordinates,
		private array $zCoordinates
	){}

	public function getCells() : SerializableVoxelCells{ return $this->cells; }

	/**
	 * @return float[]
	 * @phpstan-return list<float>
	 */
	public function getXCoordinates() : array{ return $this->xCoordinates; }

	/**
	 * @return float[]
	 * @phpstan-return list<float>
	 */
	public function getYCoordinates() : array{ return $this->yCoordinates; }

	/**
	 * @return float[]
	 * @phpstan-return list<float>
	 */
	public function getZCoordinates() : array{ return $this->zCoordinates; }
}
