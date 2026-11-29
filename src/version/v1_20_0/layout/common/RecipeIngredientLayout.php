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
use pocketmine\network\mcpe\protocol\types\recipe\ComplexAliasItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\IntIdMetaItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\ItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\ItemDescriptorType;
use pocketmine\network\mcpe\protocol\types\recipe\MolangItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\RecipeIngredient;
use pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor;

/**
 * @phpstan-extends TypeLayout<RecipeIngredient>
 */
class RecipeIngredientLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : RecipeIngredient{
		$descriptor = $source->getDescriptor();
		$type = ItemDescriptorType::tryFromLegacyId($d->unsignedByte(($descriptor?->getDescriptorType() ?? ItemDescriptorType::EMPTY)->toLegacyId()));
		$layouts = $d->getLayouts();
		$descriptor = match($type){
			ItemDescriptorType::INT_ID_META => $d->object(self::descriptorOf($descriptor, IntIdMetaItemDescriptor::class), $layouts->intIdMetaItemDescriptor),
			ItemDescriptorType::STRING_ID_META => $d->object(self::descriptorOf($descriptor, StringIdMetaItemDescriptor::class), $layouts->stringIdMetaItemDescriptor),
			ItemDescriptorType::TAG => $d->object(self::descriptorOf($descriptor, TagItemDescriptor::class), $layouts->tagItemDescriptor),
			ItemDescriptorType::MOLANG => $d->object(self::descriptorOf($descriptor, MolangItemDescriptor::class), $layouts->molangItemDescriptor),
			ItemDescriptorType::COMPLEX_ALIAS => $d->object(self::descriptorOf($descriptor, ComplexAliasItemDescriptor::class), $layouts->complexAliasItemDescriptor),
			default => null,
		};
		$count = $d->signedVarInt($source->getCount());

		return new RecipeIngredient($descriptor, $count);
	}

	protected function createBlank() : RecipeIngredient{
		return new RecipeIngredient(null, 0);
	}

	/**
	 * @phpstan-template T of ItemDescriptor
	 * @phpstan-param class-string<T> $class
	 * @phpstan-return T|null
	 */
	protected static function descriptorOf(?ItemDescriptor $descriptor, string $class) : ?ItemDescriptor{
		return $descriptor instanceof $class ? $descriptor : null;
	}
}
