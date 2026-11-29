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
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTransformRecipe;

/**
 * @phpstan-extends TypeLayout<SmithingTransformRecipe>
 */
class SmithingTransformRecipeLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : SmithingTransformRecipe{
		$recipeId = $d->string($source->getRecipeId());
		$template = $d->object($source->getTemplate(), $d->getLayouts()->recipeIngredient);
		$input = $d->object($source->getInput(), $d->getLayouts()->recipeIngredient);
		$addition = $d->object($source->getAddition(), $d->getLayouts()->recipeIngredient);
		$output = $d->object($source->getOutput(), $d->getLayouts()->itemStackWithoutStackId);
		$blockName = $d->string($source->getBlockName());
		$recipeNetId = $d->unsignedVarInt($source->getRecipeNetId());

		return new SmithingTransformRecipe($recipeId, $template, $input, $addition, $output, $blockName, $recipeNetId);
	}

	protected function createBlank() : SmithingTransformRecipe{
		return new SmithingTransformRecipe('', new RecipeIngredient(null, 0), new RecipeIngredient(null, 0), new RecipeIngredient(null, 0), ItemStack::null(), '', 0);
	}
}
