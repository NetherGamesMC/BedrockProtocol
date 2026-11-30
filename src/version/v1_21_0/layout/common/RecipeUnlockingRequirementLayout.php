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

namespace pocketmine\network\mcpe\protocol\version\v1_21_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingContext;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingRequirement;

/**
 * @phpstan-extends TypeLayout<RecipeUnlockingRequirement>
 */
class RecipeUnlockingRequirementLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : RecipeUnlockingRequirement{
		$context = RecipeUnlockingContext::tryFrom($d->unsignedByte($source->getUnlockingContext()->value)) ?? RecipeUnlockingContext::ALWAYS_UNLOCKED;
		$ingredients = $context === RecipeUnlockingContext::NONE ? $d->list(
			$source->getUnlockingIngredients() ?? [],
			static fn(PacketDescriber $d, ?RecipeIngredient $item) : RecipeIngredient => $d->object($item, $d->getLayouts()->recipeIngredient),
			null,
			PHP_INT_MAX,
			2
		) : null;

		return new RecipeUnlockingRequirement($context, $ingredients);
	}

	protected function createBlank() : RecipeUnlockingRequirement{
		return new RecipeUnlockingRequirement(RecipeUnlockingContext::ALWAYS_UNLOCKED, null);
	}
}
