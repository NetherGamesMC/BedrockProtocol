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

namespace pocketmine\network\mcpe\protocol\version\v1_21_130\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValue;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueBool;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueDouble;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueList;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueLong;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueMap;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueString;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueType;

#[Variants(DynamicValue::class, [
	DynamicValueType::BOOL => [DynamicValueBool::class, DynamicValueBoolLayout::class],
	DynamicValueType::LONG => [DynamicValueLong::class, DynamicValueLongLayout::class],
	DynamicValueType::DOUBLE => [DynamicValueDouble::class, DynamicValueDoubleLayout::class],
	DynamicValueType::STRING => [DynamicValueString::class, DynamicValueStringLayout::class],
	DynamicValueType::LIST => [DynamicValueList::class, DynamicValueListLayout::class],
	DynamicValueType::MAP => [DynamicValueMap::class, DynamicValueMapLayout::class],
], id: [DynamicValueLayout::class, 'describeId'], nullId: DynamicValueType::NULL)]
final class DynamicValueLayout{

	public static function describeId(PacketDescriber $d, ?int $id) : int{
		return $d->unsignedIntLE($id);
	}
}
