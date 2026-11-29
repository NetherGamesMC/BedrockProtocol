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
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessRecipe;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<ShapelessRecipe>
 */
class ShapelessRecipeLayout extends TypeLayout{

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
		$recipeNetId = $d->unsignedVarInt($source->getRecipeNetId());

		return new ShapelessRecipe($recipeId, $inputs, $outputs, $uuid, $blockName, $priority, null, $recipeNetId);
	}

	protected function createBlank() : ShapelessRecipe{
		return new ShapelessRecipe('', [], [], Uuid::fromString(Uuid::NIL), '', 0, null, 0);
	}
}
