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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsEntry;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsStackRequestAction;

/**
 * @phpstan-extends TypeLayout<DeprecatedCraftingResultsStackRequestAction>
 */
class DeprecatedCraftingResultsStackRequestActionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DeprecatedCraftingResultsStackRequestAction{
		$results = $d->list(self::itemStacks($source->getResults()), static fn(PacketDescriber $d, ?ItemStack $v) : ItemStack => $d->object($v, $d->getLayouts()->itemStackWithoutStackId));
		$iterations = $d->unsignedByte($source->getIterations());

		return new DeprecatedCraftingResultsStackRequestAction($results, $iterations);
	}

	/**
	 * @param (DeprecatedCraftingResultsEntry|ItemStack)[] $results
	 * @phpstan-param list<DeprecatedCraftingResultsEntry|ItemStack> $results
	 * @return ItemStack[]
	 * @phpstan-return list<ItemStack>
	 */
	private static function itemStacks(array $results) : array{
		foreach($results as $result){
			if(!$result instanceof ItemStack){
				throw new InvalidPacketDataException("Results must be ItemStack in this protocol");
			}
		}
		/** @var list<ItemStack> $results */
		return $results;
	}

	protected function createBlank() : DeprecatedCraftingResultsStackRequestAction{
		return new DeprecatedCraftingResultsStackRequestAction([], 0);
	}
}
