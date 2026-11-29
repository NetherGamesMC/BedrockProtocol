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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\recipe\PotionTypeRecipe;

/**
 * @phpstan-extends TypeLayout<PotionTypeRecipe>
 */
class PotionTypeRecipeLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PotionTypeRecipe{
		return new PotionTypeRecipe(
			$d->signedVarInt($source->getInputItemId()),
			$d->signedVarInt($source->getInputItemMeta()),
			$d->signedVarInt($source->getIngredientItemId()),
			$d->signedVarInt($source->getIngredientItemMeta()),
			$d->signedVarInt($source->getOutputItemId()),
			$d->signedVarInt($source->getOutputItemMeta())
		);
	}

	protected function createBlank() : PotionTypeRecipe{
		return new PotionTypeRecipe(0, 0, 0, 0, 0, 0);
	}
}
