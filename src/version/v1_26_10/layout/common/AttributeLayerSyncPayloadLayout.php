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
use pocketmine\network\mcpe\protocol\types\AttributeLayerSyncPayload;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSyncType;
use pocketmine\network\mcpe\protocol\types\AttributesRemoveEnvironment;
use pocketmine\network\mcpe\protocol\types\AttributesUpdateEnvironment;
use pocketmine\network\mcpe\protocol\types\AttributeUpdateLayers;
use pocketmine\network\mcpe\protocol\types\AttributeUpdateLayerSettings;

#[Variants(AttributeLayerSyncPayload::class, [
	AttributeLayerSyncType::UPDATE_LAYERS => [AttributeUpdateLayers::class, AttributeUpdateLayersLayout::class],
	AttributeLayerSyncType::UPDATE_LAYER_SETTINGS => [AttributeUpdateLayerSettings::class, AttributeUpdateLayerSettingsLayout::class],
	AttributeLayerSyncType::UPDATE_ENVIRONMENT => [AttributesUpdateEnvironment::class, AttributesUpdateEnvironmentLayout::class],
	AttributeLayerSyncType::REMOVE_ENVIRONMENT => [AttributesRemoveEnvironment::class, AttributesRemoveEnvironmentLayout::class],
])]
final class AttributeLayerSyncPayloadLayout{

}
