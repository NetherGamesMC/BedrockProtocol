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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSettings;
use pocketmine\network\mcpe\protocol\types\AttributeLayerSettingsWeightFloat;
use pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common\AttributeLayerSettingsLayout as Root;

#[OverridesLayout(Root::class)]
class AttributeLayerSettingsLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : AttributeLayerSettings{
		$sourceWeight = $source->getWeight();
		if(!$sourceWeight instanceof AttributeLayerSettingsWeightFloat){
			throw new InvalidPacketDataException("Only float weights are supported since 1.26.20");
		}
		$priority = $d->signedIntLE($source->getPriority());
		$weight = $d->object($sourceWeight, $d->getLayouts()->attributeLayerSettingsWeightFloat);
		$enabled = $d->bool($source->isEnabled());
		$transitionsPaused = $d->bool($source->isTransitionsPaused());

		return new AttributeLayerSettings($priority, $weight, $enabled, $transitionsPaused);
	}
}
