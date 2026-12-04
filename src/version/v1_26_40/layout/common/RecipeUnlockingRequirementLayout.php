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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingContext;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingRequirement;
use pocketmine\network\mcpe\protocol\version\v1_21_0\layout\common\RecipeUnlockingRequirementLayout as Root;

#[OverridesLayout(Root::class)]
class RecipeUnlockingRequirementLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : RecipeUnlockingRequirement{
		$context = RecipeUnlockingContext::fromPacket($d->signedVarInt($source->getUnlockingContext()->value));
		$ingredients = $d->optional(
			$source->getUnlockingIngredients(),
			static fn(PacketDescriber $d, ?array $items) : array => $d->list(
				$items,
				static fn(PacketDescriber $d, ?RecipeIngredient $item) : RecipeIngredient => $d->object($item, $d->getLayouts()->recipeIngredient),
				null,
				PHP_INT_MAX,
				2
			)
		);

		return new RecipeUnlockingRequirement($context, $ingredients);
	}
}
