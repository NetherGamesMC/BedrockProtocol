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
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\GrindstoneStackRequestAction;

/**
 * @phpstan-extends TypeLayout<GrindstoneStackRequestAction>
 */
class GrindstoneStackRequestActionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : GrindstoneStackRequestAction{
		$recipeId = $d->unsignedVarInt($source->getRecipeId());
		$repairCost = $d->signedVarInt($source->getRepairCost());

		return new GrindstoneStackRequestAction($recipeId, $repairCost, 0);
	}

	protected function createBlank() : GrindstoneStackRequestAction{
		return new GrindstoneStackRequestAction(0, 0, 0);
	}
}
