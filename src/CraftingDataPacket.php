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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\recipe\FurnaceRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\MaterialReducerRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\MultiRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\PotionContainerChangeRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\PotionTypeRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\ShapedRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\ShapelessRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTransformRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\SmithingTrimRecipe;

#[DescribedFields]
class CraftingDataPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CRAFTING_DATA_PACKET;

	/**
	 * Recipe type IDs used by the single type-tagged recipe list before 1.26.40. Since 1.26.40, each recipe type has
	 * its own list instead.
	 */
	public const ENTRY_SHAPELESS = 0;
	public const ENTRY_SHAPED = 1;
	public const ENTRY_FURNACE = 2;
	public const ENTRY_FURNACE_DATA = 3;
	public const ENTRY_MULTI = 4;
	public const ENTRY_USER_DATA_SHAPELESS = 5;
	public const ENTRY_SHAPELESS_CHEMISTRY = 6;
	public const ENTRY_SHAPED_CHEMISTRY = 7;
	public const ENTRY_SMITHING_TRANSFORM = 8;
	public const ENTRY_SMITHING_TRIM = 9;

	/**
	 * @var ShapedRecipe[]
	 * @phpstan-var list<ShapedRecipe>
	 */
	public array $shapedRecipes = [];
	/**
	 * @var ShapelessRecipe[]
	 * @phpstan-var list<ShapelessRecipe>
	 */
	public array $shapelessRecipes = [];
	/**
	 * @var MultiRecipe[]
	 * @phpstan-var list<MultiRecipe>
	 */
	public array $multiRecipes = [];
	/**
	 * @var ShapelessRecipe[]
	 * @phpstan-var list<ShapelessRecipe>
	 */
	public array $userDataShapelessRecipes = [];
	/**
	 * @var ShapelessRecipe[]
	 * @phpstan-var list<ShapelessRecipe>
	 */
	public array $shapelessChemistryRecipes = [];
	/**
	 * @var ShapedRecipe[]
	 * @phpstan-var list<ShapedRecipe>
	 */
	public array $shapedChemistryRecipes = [];
	/**
	 * @var SmithingTransformRecipe[]
	 * @phpstan-var list<SmithingTransformRecipe>
	 */
	public array $smithingTransformRecipes = [];
	/**
	 * @var SmithingTrimRecipe[]
	 * @phpstan-var list<SmithingTrimRecipe>
	 */
	public array $smithingTrimRecipes = [];

	/**
	 * @var PotionTypeRecipe[]
	 * @phpstan-var list<PotionTypeRecipe>
	 */
	public array $potionTypeRecipes = [];
	/**
	 * @var PotionContainerChangeRecipe[]
	 * @phpstan-var list<PotionContainerChangeRecipe>
	 */
	public array $potionContainerRecipes = [];
	/**
	 * @var MaterialReducerRecipe[]
	 * @phpstan-var list<MaterialReducerRecipe>
	 */
	public array $materialReducerRecipes = [];
	public bool $cleanRecipes = false;
	/**
	 * < ProtocolInfo::PROTOCOL_1_26_20 (part of the legacy type-tagged recipe list, ENTRY_FURNACE / ENTRY_FURNACE_DATA).
	 * Furnace recipe entry types were removed in 1.26.20, so these are not sent to newer clients.
	 *
	 * @var FurnaceRecipe[]
	 * @phpstan-var list<FurnaceRecipe>
	 */
	public array $furnaceRecipes = [];

	/**
	 * @generate-create-func
	 * @param ShapedRecipe[]                $shapedRecipes
	 * @param ShapelessRecipe[]             $shapelessRecipes
	 * @param MultiRecipe[]                 $multiRecipes
	 * @param ShapelessRecipe[]             $userDataShapelessRecipes
	 * @param ShapelessRecipe[]             $shapelessChemistryRecipes
	 * @param ShapedRecipe[]                $shapedChemistryRecipes
	 * @param SmithingTransformRecipe[]     $smithingTransformRecipes
	 * @param SmithingTrimRecipe[]          $smithingTrimRecipes
	 * @param PotionTypeRecipe[]            $potionTypeRecipes
	 * @param PotionContainerChangeRecipe[] $potionContainerRecipes
	 * @param MaterialReducerRecipe[]       $materialReducerRecipes
	 * @param FurnaceRecipe[]               $furnaceRecipes
	 * @phpstan-param list<ShapedRecipe>                $shapedRecipes
	 * @phpstan-param list<ShapelessRecipe>             $shapelessRecipes
	 * @phpstan-param list<MultiRecipe>                 $multiRecipes
	 * @phpstan-param list<ShapelessRecipe>             $userDataShapelessRecipes
	 * @phpstan-param list<ShapelessRecipe>             $shapelessChemistryRecipes
	 * @phpstan-param list<ShapedRecipe>                $shapedChemistryRecipes
	 * @phpstan-param list<SmithingTransformRecipe>     $smithingTransformRecipes
	 * @phpstan-param list<SmithingTrimRecipe>          $smithingTrimRecipes
	 * @phpstan-param list<PotionTypeRecipe>            $potionTypeRecipes
	 * @phpstan-param list<PotionContainerChangeRecipe> $potionContainerRecipes
	 * @phpstan-param list<MaterialReducerRecipe>       $materialReducerRecipes
	 * @phpstan-param list<FurnaceRecipe>               $furnaceRecipes
	 */
	public static function create(
		array $shapedRecipes,
		array $shapelessRecipes,
		array $multiRecipes,
		array $userDataShapelessRecipes,
		array $shapelessChemistryRecipes,
		array $shapedChemistryRecipes,
		array $smithingTransformRecipes,
		array $smithingTrimRecipes,
		array $potionTypeRecipes,
		array $potionContainerRecipes,
		array $materialReducerRecipes,
		bool $cleanRecipes,
		array $furnaceRecipes,
	) : self{
		$result = new self;
		$result->shapedRecipes = $shapedRecipes;
		$result->shapelessRecipes = $shapelessRecipes;
		$result->multiRecipes = $multiRecipes;
		$result->userDataShapelessRecipes = $userDataShapelessRecipes;
		$result->shapelessChemistryRecipes = $shapelessChemistryRecipes;
		$result->shapedChemistryRecipes = $shapedChemistryRecipes;
		$result->smithingTransformRecipes = $smithingTransformRecipes;
		$result->smithingTrimRecipes = $smithingTrimRecipes;
		$result->potionTypeRecipes = $potionTypeRecipes;
		$result->potionContainerRecipes = $potionContainerRecipes;
		$result->materialReducerRecipes = $materialReducerRecipes;
		$result->cleanRecipes = $cleanRecipes;
		$result->furnaceRecipes = $furnaceRecipes;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCraftingData($this);
	}
}
