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
use pocketmine\network\mcpe\protocol\types\recipe\MaterialReducerRecipe;
use pocketmine\network\mcpe\protocol\types\recipe\MaterialReducerRecipeOutput;

/**
 * @phpstan-extends TypeLayout<MaterialReducerRecipe>
 */
class MaterialReducerRecipeLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : MaterialReducerRecipe{
		$inputIdAndData = $d->signedVarInt(($source->getInputItemId() << 16) | $source->getInputItemMeta());
		$outputs = $d->list(
			$source->getOutputs(),
			static fn(PacketDescriber $d, ?MaterialReducerRecipeOutput $item) : MaterialReducerRecipeOutput => $d->object($item, $d->getLayouts()->materialReducerRecipeOutput),
			null,
			PHP_INT_MAX,
			2
		);

		return new MaterialReducerRecipe($inputIdAndData >> 16, $inputIdAndData & 0x7fff, $outputs);
	}

	protected function createBlank() : MaterialReducerRecipe{
		return new MaterialReducerRecipe(0, 0, []);
	}
}
