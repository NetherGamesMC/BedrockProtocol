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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironment;
use pocketmine\network\mcpe\protocol\types\AttributeLayer;
use pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common\AttributeLayerLayout as Root;

#[OverridesLayout(Root::class)]
class AttributeLayerLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : AttributeLayer{
		$name = $d->string($source->getName());
		$noiseName = $d->optional($source->getNoiseName(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$dimension = $d->signedVarInt($source->getDimension());
		$settings = $d->object($source->getSettings(), $d->getLayouts()->attributeLayerSettings);
		$attributes = $d->list($source->getAttributes(), static fn(PacketDescriber $d, ?AttributeEnvironment $v) : AttributeEnvironment => $d->object($v, $d->getLayouts()->attributeEnvironment));

		return new AttributeLayer($name, $noiseName, $dimension, $settings, $attributes);
	}
}
