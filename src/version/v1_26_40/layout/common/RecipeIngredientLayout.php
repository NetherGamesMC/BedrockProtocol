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
use pocketmine\network\mcpe\protocol\types\recipe\ItemDescriptorType;
use pocketmine\network\mcpe\protocol\types\recipe\MolangItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\RecipeIngredientLayout as Root;

#[OverridesLayout(Root::class)]
class RecipeIngredientLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : RecipeIngredient{
		$descriptor = $source->getDescriptor();
		$present = $d->unsignedByte($descriptor === null ? 0 : 1);
		if($present === 0){
			$meta = $d->signedVarInt(32767);
			if($meta !== 32767){
				throw new InvalidPacketDataException("Expected meta 32767 for empty item descriptor, got $meta");
			}
			$descriptor = null;
		}elseif($present === 1){
			$layouts = $d->getLayouts();
			$type = ItemDescriptorType::fromPacket($d->string(($descriptor?->getDescriptorType() ?? ItemDescriptorType::EMPTY)->value));
			$descriptor = match($type){
				ItemDescriptorType::STRING_ID_META => $d->object(self::descriptorOf($descriptor, StringIdMetaItemDescriptor::class), $layouts->stringIdMetaItemDescriptor),
				ItemDescriptorType::TAG => $d->object(self::descriptorOf($descriptor, TagItemDescriptor::class), $layouts->tagItemDescriptor),
				ItemDescriptorType::MOLANG => $d->object(self::descriptorOf($descriptor, MolangItemDescriptor::class), $layouts->molangItemDescriptor),
				ItemDescriptorType::EMPTY => null,
				default => throw new InvalidPacketDataException("Item descriptor type " . $type->name . " is not supported by this protocol version"),
			};
		}else{
			throw new InvalidPacketDataException("Expected 0 or 1 for item descriptor variant, got $present");
		}
		$count = $d->signedVarInt($source->getCount());

		return new RecipeIngredient($descriptor, $count);
	}
}
