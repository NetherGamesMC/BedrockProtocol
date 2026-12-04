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
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeUnlockingRequirement;
use pocketmine\network\mcpe\protocol\types\recipe\ShapedRecipe;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ShapedRecipeLayout as Root;
use function array_chunk;
use function array_merge;

#[OverridesLayout(Root::class)]
class ShapedRecipeLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : ShapedRecipe{
		$recipeId = $d->string($source->getRecipeId());
		$width = $d->signedVarInt($source->getWidth());
		$height = $d->signedVarInt($source->getHeight());
		$total = $width * $height;
		$cellCount = $d->unsignedVarInt($total);
		if($cellCount !== $total){
			throw new InvalidPacketDataException("Provided ingredient count $cellCount does not match width $width * height $height");
		}
		if($width < 1 || $height < 1){
			throw new InvalidPacketDataException("The recipe has to be at least one ingredient wide and high");
		}
		$cells = $d->list(
			array_merge(...$source->getInput()),
			static fn(PacketDescriber $d, ?RecipeIngredient $item) : RecipeIngredient => $d->object($item, $d->getLayouts()->recipeIngredient),
			static fn(PacketDescriber $d, ?int $count) : int => $total,
			PHP_INT_MAX,
			2
		);
		$input = array_chunk($cells, $width);
		$outputs = $d->list(
			$source->getOutput(),
			static fn(PacketDescriber $d, ?ItemStack $item) : ItemStack => $d->object($item, $d->getLayouts()->itemStackWithoutStackId),
			null,
			PHP_INT_MAX,
			1
		);
		$uuid = $d->uuid($source->getUuid());
		$blockName = $d->string($source->getBlockName());
		$priority = $d->signedVarInt($source->getPriority());
		$symmetric = $d->bool($source->isSymmetric());
		$unlockingRequirement = $d->optional($source->getUnlockingRequirement(), static fn(PacketDescriber $d, ?RecipeUnlockingRequirement $requirement) : RecipeUnlockingRequirement => $d->object($requirement, $d->getLayouts()->recipeUnlockingRequirement));
		$recipeNetId = $d->unsignedVarInt($source->getRecipeNetId());

		return new ShapedRecipe($recipeId, $input, $outputs, $uuid, $blockName, $priority, $symmetric, $unlockingRequirement, $recipeNetId);
	}
}
