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

final class TrimMaterial{

	public function __construct(
		private string $materialId,
		private string $color,
		private string $itemId
	){}

	public function getMaterialId() : string{ return $this->materialId; }

	public function getColor() : string{ return $this->color; }

	public function getItemId() : string{ return $this->itemId; }
}
