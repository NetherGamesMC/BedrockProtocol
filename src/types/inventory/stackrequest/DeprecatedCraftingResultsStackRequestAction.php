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

namespace pocketmine\network\mcpe\protocol\types\inventory\stackrequest;

use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

/**
 * Not clear what this is needed for, but it is very clearly marked as deprecated, so hopefully it'll go away before I
 * have to write a proper description for it.
 * Spec name: ItemStackRequestCraftResultsDeprecatedAction
 *
 * The result format depends on the protocol: since 1.26.40, results are DeprecatedCraftingResultsEntry; older protocols
 * send ItemStack (without stack ID). Decoding produces the type matching the protocol, and encoding requires it.
 */
final class DeprecatedCraftingResultsStackRequestAction extends ItemStackRequestAction{
	use GetTypeIdFromConstTrait;

	public const ID = ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING;

	/**
	 * @param DeprecatedCraftingResultsEntry[]|ItemStack[] $results
	 * @phpstan-param list<DeprecatedCraftingResultsEntry|ItemStack> $results
	 */
	public function __construct(
		private array $results,
		private int $iterations
	){}

	/**
	 * @return DeprecatedCraftingResultsEntry[]|ItemStack[]
	 * @phpstan-return list<DeprecatedCraftingResultsEntry|ItemStack>
	 */
	public function getResults() : array{ return $this->results; }

	public function getIterations() : int{ return $this->iterations; }
}
