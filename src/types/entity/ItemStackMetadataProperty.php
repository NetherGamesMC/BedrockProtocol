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

namespace pocketmine\network\mcpe\protocol\types\entity;

use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

final class ItemStackMetadataProperty implements MetadataProperty{
	use GetTypeIdFromConstTrait;

	public const ID = EntityMetadataTypes::ITEM_STACK;

	public function __construct(private ItemStack $value){}

	public function getValue() : ItemStack{
		return $this->value;
	}

	public function equals(MetadataProperty $other) : bool{
		return $other instanceof self &&
			$other->value->getId() === $this->value->getId() &&
			$other->value->getMeta() === $this->value->getMeta() &&
			$other->value->getCount() === $this->value->getCount() &&
			$other->value->getRawExtraData() === $this->value->getRawExtraData();
	}
}
