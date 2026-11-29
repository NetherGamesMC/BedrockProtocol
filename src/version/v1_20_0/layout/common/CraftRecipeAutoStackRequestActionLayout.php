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
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftRecipeAutoStackRequestAction;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;

/**
 * @phpstan-extends TypeLayout<CraftRecipeAutoStackRequestAction>
 */
class CraftRecipeAutoStackRequestActionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CraftRecipeAutoStackRequestAction{
		$recipeId = $d->unsignedVarInt($source->getRecipeId());
		$repetitions = $d->unsignedByte($source->getRepetitions());
		$ingredients = $d->list($source->getIngredients(), static fn(PacketDescriber $d, ?RecipeIngredient $v) : RecipeIngredient => $d->object($v, $d->getLayouts()->stackRequestIngredient), static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedByte($count), 255);

		return new CraftRecipeAutoStackRequestAction($recipeId, $repetitions, $ingredients);
	}

	protected function createBlank() : CraftRecipeAutoStackRequestAction{
		return new CraftRecipeAutoStackRequestAction(0, 0, []);
	}
}
