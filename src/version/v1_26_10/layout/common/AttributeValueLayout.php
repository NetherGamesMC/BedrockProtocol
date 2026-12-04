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
use pocketmine\network\mcpe\protocol\types\AttributeValue;
use pocketmine\network\mcpe\protocol\types\AttributeValueBool;
use pocketmine\network\mcpe\protocol\types\AttributeValueColor;
use pocketmine\network\mcpe\protocol\types\AttributeValueFloat;
use pocketmine\network\mcpe\protocol\types\AttributeValueType;

#[Variants(AttributeValue::class, [
	AttributeValueType::BOOL => [AttributeValueBool::class, AttributeValueBoolLayout::class],
	AttributeValueType::FLOAT => [AttributeValueFloat::class, AttributeValueFloatLayout::class],
	AttributeValueType::COLOR => [AttributeValueColor::class, AttributeValueColorLayout::class],
])]
final class AttributeValueLayout{

}
