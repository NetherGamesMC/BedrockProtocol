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
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsEntry;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsStackRequestAction;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\DeprecatedCraftingResultsStackRequestActionLayout as Root;

#[OverridesLayout(Root::class)]
class DeprecatedCraftingResultsStackRequestActionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : DeprecatedCraftingResultsStackRequestAction{
		$results = $d->list(self::entries($source->getResults()), static fn(PacketDescriber $d, ?DeprecatedCraftingResultsEntry $v) : DeprecatedCraftingResultsEntry => $d->object($v, $d->getLayouts()->deprecatedCraftingResultsEntry));
		$iterations = $d->unsignedByte($source->getIterations());

		return new DeprecatedCraftingResultsStackRequestAction($results, $iterations);
	}

	/**
	 * @param (DeprecatedCraftingResultsEntry|ItemStack)[] $results
	 * @phpstan-param list<DeprecatedCraftingResultsEntry|ItemStack> $results
	 * @return DeprecatedCraftingResultsEntry[]
	 * @phpstan-return list<DeprecatedCraftingResultsEntry>
	 */
	private static function entries(array $results) : array{
		foreach($results as $result){
			if(!$result instanceof DeprecatedCraftingResultsEntry){
				throw new InvalidPacketDataException("Results must be DeprecatedCraftingResultsEntry in this protocol");
			}
		}
		/** @var list<DeprecatedCraftingResultsEntry> $results */
		return $results;
	}
}
