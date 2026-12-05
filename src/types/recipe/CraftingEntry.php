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

namespace pocketmine\network\mcpe\protocol\types\recipe;

abstract class CraftingEntry{
	public const TYPE_SHAPELESS = 0;
	public const TYPE_SHAPED = 1;
	public const TYPE_FURNACE = 2;
	public const TYPE_FURNACE_DATA = 3;
	public const TYPE_ENCHANT_LIST = 4;
	public const TYPE_MULTI = 5;

	abstract public function getType() : int;
}
