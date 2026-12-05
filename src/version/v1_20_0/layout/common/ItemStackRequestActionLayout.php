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
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\BeaconPaymentStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftingConsumeInputStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftingCreateSpecificResultStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftRecipeAutoStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftRecipeOptionalStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftRecipeStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftReservedStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CreativeCreateStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingNonImplementedStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DestroyStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DropStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\GrindstoneStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestActionType;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\LabTableCombineStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\LoomStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\MineBlockStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\PlaceIntoBundleStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\PlaceStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\SwapStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\TakeFromBundleStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\TakeStackRequestAction;
use pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common\CraftReservedStackRequestActionLayout;

#[Variants(ItemStackRequestAction::class, ItemStackRequestActionLayout::VARIANTS, id: [ItemStackRequestActionLayout::class, 'describeId'])]
final class ItemStackRequestActionLayout{
	public const VARIANTS = [
		ItemStackRequestActionType::TAKE => [TakeStackRequestAction::class, TakeStackRequestActionLayout::class],
		ItemStackRequestActionType::PLACE => [PlaceStackRequestAction::class, PlaceStackRequestActionLayout::class],
		ItemStackRequestActionType::SWAP => [SwapStackRequestAction::class, SwapStackRequestActionLayout::class],
		ItemStackRequestActionType::DROP => [DropStackRequestAction::class, DropStackRequestActionLayout::class],
		ItemStackRequestActionType::DESTROY => [DestroyStackRequestAction::class, DestroyStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_CONSUME_INPUT => [CraftingConsumeInputStackRequestAction::class, CraftingConsumeInputStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_CREATE_SPECIFIC_RESULT => [CraftingCreateSpecificResultStackRequestAction::class, CraftingCreateSpecificResultStackRequestActionLayout::class],
		ItemStackRequestActionType::PLACE_INTO_BUNDLE => [PlaceIntoBundleStackRequestAction::class, PlaceIntoBundleStackRequestActionLayout::class],
		ItemStackRequestActionType::TAKE_FROM_BUNDLE => [TakeFromBundleStackRequestAction::class, TakeFromBundleStackRequestActionLayout::class],
		ItemStackRequestActionType::LAB_TABLE_COMBINE => [LabTableCombineStackRequestAction::class, LabTableCombineStackRequestActionLayout::class],
		ItemStackRequestActionType::BEACON_PAYMENT => [BeaconPaymentStackRequestAction::class, BeaconPaymentStackRequestActionLayout::class],
		ItemStackRequestActionType::MINE_BLOCK => [MineBlockStackRequestAction::class, MineBlockStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_RECIPE => [CraftRecipeStackRequestAction::class, CraftRecipeStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_RECIPE_AUTO => [CraftRecipeAutoStackRequestAction::class, CraftRecipeAutoStackRequestActionLayout::class],
		ItemStackRequestActionType::CREATIVE_CREATE => [CreativeCreateStackRequestAction::class, CreativeCreateStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_RECIPE_OPTIONAL => [CraftRecipeOptionalStackRequestAction::class, CraftRecipeOptionalStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_GRINDSTONE => [GrindstoneStackRequestAction::class, GrindstoneStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_LOOM => [LoomStackRequestAction::class, LoomStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_RESERVED => [CraftReservedStackRequestAction::class, CraftReservedStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_NON_IMPLEMENTED_DEPRECATED_ASK_TY_LAING => [DeprecatedCraftingNonImplementedStackRequestAction::class, DeprecatedCraftingNonImplementedStackRequestActionLayout::class],
		ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING => [DeprecatedCraftingResultsStackRequestAction::class, DeprecatedCraftingResultsStackRequestActionLayout::class],
	];

	public static function describeId(PacketDescriber $d, ?int $id) : int{
		$legacyId = $d->unsignedByte($id === null ? null : ItemStackRequestActionType::toLegacyId($id) ?? throw new InvalidPacketDataException("Item stack request action type $id is not supported by this protocol"));

		return ItemStackRequestActionType::fromLegacyId($legacyId) ?? throw new InvalidPacketDataException("Unhandled item stack request action type $legacyId");
	}
}
