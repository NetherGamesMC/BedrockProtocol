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
use pocketmine\network\mcpe\protocol\types\recipe\MolangItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\StackRequestIngredientLayout as Root;

#[OverridesLayout(Root::class)]
class StackRequestIngredientLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : RecipeIngredient{
		$descriptor = $d->nullableVariant($source->getDescriptor(), $d->getLayouts()->normalItemDescriptor);
		if($descriptor !== null && !$descriptor instanceof StringIdMetaItemDescriptor && !$descriptor instanceof TagItemDescriptor && !$descriptor instanceof MolangItemDescriptor){
			throw new InvalidPacketDataException("Item descriptor type " . $descriptor->getDescriptorType()->name . " is not supported by this protocol version");
		}
		$count = $d->unsignedShortLE($source->getCount());

		return new RecipeIngredient($descriptor, $count);
	}
}
