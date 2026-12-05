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
use Ramsey\Uuid\UuidInterface;

final class ShapedCraftingEntry extends CraftingEntry{

	/**
	 * @param ItemStack[][] $ingredients
	 * @phpstan-param list<list<ItemStack>> $ingredients
	 */
	public function __construct(
		public readonly int $width,
		public readonly int $height,
		public readonly array $ingredients,
		public readonly ItemStack $result,
		public readonly UuidInterface $id
	){}

	public function getType() : int{ return self::TYPE_SHAPED; }
}
