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

use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

final class FurnaceCraftingEntry extends CraftingEntry{

	public function __construct(
		public readonly int $inputId,
		public readonly ?int $inputMeta,
		public readonly ItemStack $result
	){}

	public function getType() : int{
		return $this->inputMeta === null || $this->inputMeta === 0 ? self::TYPE_FURNACE : self::TYPE_FURNACE_DATA;
	}
}
