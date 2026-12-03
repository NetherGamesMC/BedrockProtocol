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
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreChange;
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreOperation;
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreRemoval;
use pocketmine\network\mcpe\protocol\types\ddui\DataStoreUpdate;

#[Variants(DataStoreOperation::class, [
	DataStoreUpdate::ID => [DataStoreUpdate::class, DataStoreUpdateLayout::class],
	DataStoreChange::ID => [DataStoreChange::class, DataStoreChangeLayout::class],
	DataStoreRemoval::ID => [DataStoreRemoval::class, DataStoreRemovalLayout::class],
])]
final class DataStoreOperationLayout{
}
