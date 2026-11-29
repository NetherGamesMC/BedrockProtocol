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

use pocketmine\color\Color;

final class MapInfoRequestPacketClientPixel{

	public const Y_INDEX_MULTIPLIER = 128;

	public function __construct(
		public Color $color,
		public int $x,
		public int $y
	){}

	public function getColor() : Color{ return $this->color; }

	public function getX() : int{ return $this->x; }

	public function getY() : int{ return $this->y; }
}
