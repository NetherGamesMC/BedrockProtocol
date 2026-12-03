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

use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\ddui\update\BoolDataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\ddui\update\DataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\ddui\update\DataStoreUpdateValueType;
use pocketmine\network\mcpe\protocol\types\ddui\update\DoubleDataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\ddui\update\StringDataStoreUpdateValue;

#[Variants(DataStoreUpdateValue::class, [
	DataStoreUpdateValueType::DOUBLE => [DoubleDataStoreUpdateValue::class, DoubleDataStoreUpdateValueLayout::class],
	DataStoreUpdateValueType::BOOL => [BoolDataStoreUpdateValue::class, BoolDataStoreUpdateValueLayout::class],
	DataStoreUpdateValueType::STRING => [StringDataStoreUpdateValue::class, StringDataStoreUpdateValueLayout::class],
])]
final class DataStoreUpdateValueLayout{
}
