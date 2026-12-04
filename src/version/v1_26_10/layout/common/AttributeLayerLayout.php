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
use pocketmine\network\mcpe\protocol\types\AttributeEnvironment;
use pocketmine\network\mcpe\protocol\types\AttributeLayer;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSettings;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSettingsWeightFloat;

/**
 * @phpstan-extends TypeLayout<AttributeLayer>
 */
class AttributeLayerLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeLayer{
		$name = $d->string($source->getName());
		$dimension = $d->signedVarInt($source->getDimension());
		$settings = $d->object($source->getSettings(), $d->getLayouts()->attributeLayerSettings);
		$attributes = $d->list($source->getAttributes(), static fn(PacketDescriber $d, ?AttributeEnvironment $v) : AttributeEnvironment => $d->object($v, $d->getLayouts()->attributeEnvironment));

		return new AttributeLayer($name, null, $dimension, $settings, $attributes);
	}

	protected function createBlank() : AttributeLayer{
		return new AttributeLayer('', null, 0, new AttributeLayerSettings(0, new AttributeLayerSettingsWeightFloat(0.0), false, false), []);
	}
}
