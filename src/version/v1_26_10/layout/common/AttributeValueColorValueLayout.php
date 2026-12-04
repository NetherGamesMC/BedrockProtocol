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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\AttributeValueColorArray;
use pocketmine\network\mcpe\protocol\types\AttributeValueColorString;
use pocketmine\network\mcpe\protocol\types\AttributeValueColorType;
use pocketmine\network\mcpe\protocol\types\AttributeValueColorValue;

#[Variants(AttributeValueColorValue::class, [
	AttributeValueColorType::STRING => [AttributeValueColorString::class, AttributeValueColorStringLayout::class],
	AttributeValueColorType::ARRAY => [AttributeValueColorArray::class, AttributeValueColorArrayLayout::class],
])]
final class AttributeValueColorValueLayout{

}
