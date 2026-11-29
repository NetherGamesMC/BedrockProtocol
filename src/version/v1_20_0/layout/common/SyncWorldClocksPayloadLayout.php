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

use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\SyncWorldClocksAddTimeMarker;
use pocketmine\network\mcpe\protocol\types\SyncWorldClocksInitializeRegistry;
use pocketmine\network\mcpe\protocol\types\SyncWorldClocksPayload;
use pocketmine\network\mcpe\protocol\types\SyncWorldClocksRemoveTimeMarker;
use pocketmine\network\mcpe\protocol\types\SyncWorldClocksSyncState;

#[Variants(SyncWorldClocksPayload::class, [
	SyncWorldClocksSyncState::ID => [SyncWorldClocksSyncState::class, SyncWorldClocksSyncStateLayout::class],
	SyncWorldClocksInitializeRegistry::ID => [SyncWorldClocksInitializeRegistry::class, SyncWorldClocksInitializeRegistryLayout::class],
	SyncWorldClocksAddTimeMarker::ID => [SyncWorldClocksAddTimeMarker::class, SyncWorldClocksAddTimeMarkerLayout::class],
	SyncWorldClocksRemoveTimeMarker::ID => [SyncWorldClocksRemoveTimeMarker::class, SyncWorldClocksRemoveTimeMarkerLayout::class],
])]
final class SyncWorldClocksPayloadLayout{

}
