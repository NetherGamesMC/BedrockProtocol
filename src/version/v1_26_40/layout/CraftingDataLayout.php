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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\network\mcpe\protocol\CraftingDataPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\types\recipe\MultiRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\ShapedRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTransformRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTrimRecipe;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\CraftingDataLayout as Previous;

#[DescribesPacket(CraftingDataPacket::class)]
class CraftingDataLayout extends Previous{

	protected function describeRecipes(PacketDescriber $d, CraftingDataPacket $p) : void{
		$p->shapedRecipes = $d->list(
			$p->shapedRecipes,
			static fn(PacketDescriber $d, ?ShapedRecipe $recipe) : ShapedRecipe => $d->object($recipe, $d->getLayouts()->shapedRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->shapelessRecipes = $d->list(
			$p->shapelessRecipes,
			static fn(PacketDescriber $d, ?ShapelessRecipe $recipe) : ShapelessRecipe => $d->object($recipe, $d->getLayouts()->shapelessRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->multiRecipes = $d->list(
			$p->multiRecipes,
			static fn(PacketDescriber $d, ?MultiRecipe $recipe) : MultiRecipe => $d->object($recipe, $d->getLayouts()->multiRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->userDataShapelessRecipes = $d->list(
			$p->userDataShapelessRecipes,
			static fn(PacketDescriber $d, ?ShapelessRecipe $recipe) : ShapelessRecipe => $d->object($recipe, $d->getLayouts()->shapelessRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->shapelessChemistryRecipes = $d->list(
			$p->shapelessChemistryRecipes,
			static fn(PacketDescriber $d, ?ShapelessRecipe $recipe) : ShapelessRecipe => $d->object($recipe, $d->getLayouts()->shapelessRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->shapedChemistryRecipes = $d->list(
			$p->shapedChemistryRecipes,
			static fn(PacketDescriber $d, ?ShapedRecipe $recipe) : ShapedRecipe => $d->object($recipe, $d->getLayouts()->shapedRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->smithingTransformRecipes = $d->list(
			$p->smithingTransformRecipes,
			static fn(PacketDescriber $d, ?SmithingTransformRecipe $recipe) : SmithingTransformRecipe => $d->object($recipe, $d->getLayouts()->smithingTransformRecipe),
			null,
			PHP_INT_MAX,
			1
		);
		$p->smithingTrimRecipes = $d->list(
			$p->smithingTrimRecipes,
			static fn(PacketDescriber $d, ?SmithingTrimRecipe $recipe) : SmithingTrimRecipe => $d->object($recipe, $d->getLayouts()->smithingTrimRecipe),
			null,
			PHP_INT_MAX,
			1
		);
	}
}
