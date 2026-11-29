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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\CraftingDataPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\recipe\FurnaceRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\MaterialReducerRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\MultiRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\PotionContainerChangeRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\PotionTypeRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\ShapedRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTransformRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTrimRecipe;
use function in_array;

/**
 * @phpstan-extends PacketLayout<CraftingDataPacket>
 */
#[DescribesPacket(CraftingDataPacket::class, id: CraftingDataPacket::NETWORK_ID)]
class CraftingDataLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$this->describeRecipes($d, $p);
		$p->potionTypeRecipes = $d->list(
			$p->potionTypeRecipes,
			static fn(PacketDescriber $d, ?PotionTypeRecipe $recipe) : PotionTypeRecipe => $d->object($recipe, $d->getLayouts()->potionTypeRecipe),
			null,
			PHP_INT_MAX,
			6
		);
		$p->potionContainerRecipes = $d->list(
			$p->potionContainerRecipes,
			static fn(PacketDescriber $d, ?PotionContainerChangeRecipe $recipe) : PotionContainerChangeRecipe => $d->object($recipe, $d->getLayouts()->potionContainerChangeRecipe),
			null,
			PHP_INT_MAX,
			3
		);
		$p->materialReducerRecipes = $d->list(
			$p->materialReducerRecipes,
			static fn(PacketDescriber $d, ?MaterialReducerRecipe $recipe) : MaterialReducerRecipe => $d->object($recipe, $d->getLayouts()->materialReducerRecipe),
			null,
			PHP_INT_MAX,
			2
		);
		$p->cleanRecipes = $d->bool($p->cleanRecipes);
	}

	protected function describeRecipes(PacketDescriber $d, CraftingDataPacket $p) : void{
		$this->describeRecipeEntries($d, $p, true);
	}

	protected function describeRecipeEntries(PacketDescriber $d, CraftingDataPacket $p, bool $furnaces) : void{
		$entries = $d->list(
			self::entriesOf($p, $furnaces),
			static fn(PacketDescriber $d, ?array $entry) : array => self::describeEntry($d, $entry),
			null,
			PHP_INT_MAX,
			2
		);
		$p->shapelessRecipes = $this->recipesOfKind($d, $entries, ShapelessRecipe::class, CraftingDataPacket::ENTRY_SHAPELESS);
		$p->userDataShapelessRecipes = $this->recipesOfKind($d, $entries, ShapelessRecipe::class, CraftingDataPacket::ENTRY_USER_DATA_SHAPELESS);
		$p->shapelessChemistryRecipes = $this->recipesOfKind($d, $entries, ShapelessRecipe::class, CraftingDataPacket::ENTRY_SHAPELESS_CHEMISTRY);
		$p->shapedRecipes = $this->recipesOfKind($d, $entries, ShapedRecipe::class, CraftingDataPacket::ENTRY_SHAPED);
		$p->shapedChemistryRecipes = $this->recipesOfKind($d, $entries, ShapedRecipe::class, CraftingDataPacket::ENTRY_SHAPED_CHEMISTRY);
		$p->furnaceRecipes = $this->recipesOfKind($d, $entries, FurnaceRecipe::class, CraftingDataPacket::ENTRY_FURNACE, CraftingDataPacket::ENTRY_FURNACE_DATA);
		$p->multiRecipes = $this->recipesOfKind($d, $entries, MultiRecipe::class, CraftingDataPacket::ENTRY_MULTI);
		$p->smithingTransformRecipes = $this->recipesOfKind($d, $entries, SmithingTransformRecipe::class, CraftingDataPacket::ENTRY_SMITHING_TRANSFORM);
		$p->smithingTrimRecipes = $this->recipesOfKind($d, $entries, SmithingTrimRecipe::class, CraftingDataPacket::ENTRY_SMITHING_TRIM);
	}

	/**
	 * @phpstan-return list<array{int, object}>
	 */
	private static function entriesOf(CraftingDataPacket $p, bool $furnaces) : array{
		$entries = [];
		foreach($p->shapelessRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_SHAPELESS, $recipe];
		}
		foreach($p->shapedRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_SHAPED, $recipe];
		}
		if($furnaces){
			foreach($p->furnaceRecipes as $recipe){
				$entries[] = [$recipe->getTypeId(), $recipe];
			}
		}
		foreach($p->multiRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_MULTI, $recipe];
		}
		foreach($p->userDataShapelessRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_USER_DATA_SHAPELESS, $recipe];
		}
		foreach($p->shapelessChemistryRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_SHAPELESS_CHEMISTRY, $recipe];
		}
		foreach($p->shapedChemistryRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_SHAPED_CHEMISTRY, $recipe];
		}
		foreach($p->smithingTransformRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_SMITHING_TRANSFORM, $recipe];
		}
		foreach($p->smithingTrimRecipes as $recipe){
			$entries[] = [CraftingDataPacket::ENTRY_SMITHING_TRIM, $recipe];
		}
		return $entries;
	}

	/**
	 * @phpstan-param array{int, object}|null $entry
	 * @phpstan-return array{int, object}
	 */
	private static function describeEntry(PacketDescriber $d, ?array $entry) : array{
		$type = $d->signedVarInt($entry[0] ?? null);
		$layouts = $d->getLayouts();
		$recipe = match($type){
			CraftingDataPacket::ENTRY_SHAPELESS,
			CraftingDataPacket::ENTRY_USER_DATA_SHAPELESS,
			CraftingDataPacket::ENTRY_SHAPELESS_CHEMISTRY => $d->object(self::recipeOf($entry, ShapelessRecipe::class), $layouts->shapelessRecipe),
			CraftingDataPacket::ENTRY_SHAPED,
			CraftingDataPacket::ENTRY_SHAPED_CHEMISTRY => $d->object(self::recipeOf($entry, ShapedRecipe::class), $layouts->shapedRecipe),
			CraftingDataPacket::ENTRY_FURNACE => $d->object(self::recipeOf($entry, FurnaceRecipe::class), $layouts->furnaceRecipe),
			CraftingDataPacket::ENTRY_FURNACE_DATA => $d->object(self::recipeOf($entry, FurnaceRecipe::class), $layouts->furnaceRecipeWithData),
			CraftingDataPacket::ENTRY_MULTI => $d->object(self::recipeOf($entry, MultiRecipe::class), $layouts->multiRecipe),
			CraftingDataPacket::ENTRY_SMITHING_TRANSFORM => $d->object(self::recipeOf($entry, SmithingTransformRecipe::class), $layouts->smithingTransformRecipe),
			CraftingDataPacket::ENTRY_SMITHING_TRIM => $d->object(self::recipeOf($entry, SmithingTrimRecipe::class), $layouts->smithingTrimRecipe),
			default => throw new InvalidPacketDataException("Unhandled recipe type $type"),
		};
		return [$type, $recipe];
	}

	/**
	 * @phpstan-template T of object
	 * @phpstan-param array{int, object}|null $entry
	 * @phpstan-param class-string<T> $class
	 * @phpstan-return T|null
	 */
	private static function recipeOf(?array $entry, string $class) : ?object{
		$recipe = $entry[1] ?? null;
		return $recipe instanceof $class ? $recipe : null;
	}

	/**
	 * @phpstan-template T of object
	 * @phpstan-param list<array{int, object}> $entries
	 * @phpstan-param class-string<T> $class
	 * @phpstan-return list<T>
	 */
	protected function recipesOfKind(PacketDescriber $d, array $entries, string $class, int ...$types) : array{
		$recipes = [];
		foreach($entries as [$type, $recipe]){
			if($recipe instanceof $class && in_array($type, $types, true)){
				$recipes[] = $recipe;
			}
		}
		return $recipes;
	}
}
