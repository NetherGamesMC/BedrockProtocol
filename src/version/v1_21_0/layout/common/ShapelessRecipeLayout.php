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
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingContext;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingRequirement;
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessRecipe;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ShapelessRecipeLayout as Root;

#[OverridesLayout(Root::class)]
class ShapelessRecipeLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : ShapelessRecipe{
		$recipeId = $d->string($source->getRecipeId());
		$inputs = $d->list(
			$source->getInputs(),
			static fn(PacketDescriber $d, ?RecipeIngredient $item) : RecipeIngredient => $d->object($item, $d->getLayouts()->recipeIngredient),
			null,
			PHP_INT_MAX,
			2
		);
		$outputs = $d->list(
			$source->getOutputs(),
			static fn(PacketDescriber $d, ?ItemStack $item) : ItemStack => $d->object($item, $d->getLayouts()->itemStackWithoutStackId),
			null,
			PHP_INT_MAX,
			1
		);
		$uuid = $d->uuid($source->getUuid());
		$blockName = $d->string($source->getBlockName());
		$priority = $d->signedVarInt($source->getPriority());
		$unlockingRequirement = $d->object($source->getUnlockingRequirement() ?? new RecipeUnlockingRequirement(RecipeUnlockingContext::ALWAYS_UNLOCKED, null), $d->getLayouts()->recipeUnlockingRequirement);
		$recipeNetId = $d->unsignedVarInt($source->getRecipeNetId());

		return new ShapelessRecipe($recipeId, $inputs, $outputs, $uuid, $blockName, $priority, $unlockingRequirement, $recipeNetId);
	}
}
