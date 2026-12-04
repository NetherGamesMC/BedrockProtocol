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

/**
 * @phpstan-extends TypeLayout<AttributeLayerSettings>
 */
class AttributeLayerSettingsLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeLayerSettings{
		$priority = $d->signedIntLE($source->getPriority());
		$weight = $d->variant($source->getWeight(), $d->getLayouts()->attributeLayerSettingsWeight);
		$enabled = $d->bool($source->isEnabled());
		$transitionsPaused = $d->bool($source->isTransitionsPaused());

		return new AttributeLayerSettings($priority, $weight, $enabled, $transitionsPaused);
	}

	protected function createBlank() : AttributeLayerSettings{
		return new AttributeLayerSettings(0, new AttributeLayerSettingsWeightFloat(0.0), false, false);
	}
}
