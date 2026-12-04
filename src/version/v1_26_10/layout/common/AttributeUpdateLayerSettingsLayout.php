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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSettings;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSettingsWeightFloat;
use pocketmine\network\mcpe\protocol\types\AttributeUpdateLayerSettings;

/**
 * @phpstan-extends TypeLayout<AttributeUpdateLayerSettings>
 */
class AttributeUpdateLayerSettingsLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeUpdateLayerSettings{
		$name = $d->string($source->getName());
		$dimension = $d->signedVarInt($source->getDimension());
		$settings = $d->object($source->getSettings(), $d->getLayouts()->attributeLayerSettings);

		return new AttributeUpdateLayerSettings($name, $dimension, $settings);
	}

	protected function createBlank() : AttributeUpdateLayerSettings{
		return new AttributeUpdateLayerSettings('', 0, new AttributeLayerSettings(0, new AttributeLayerSettingsWeightFloat(0.0), false, false));
	}
}
