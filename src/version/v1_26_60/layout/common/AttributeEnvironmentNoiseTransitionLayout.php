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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentNoiseTransition;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentNoiseTransitionSettings;
use pocketmine\network\mcpe\protocol\types\AttributeValueBool;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\types\NoiseAlignment;
use pocketmine\network\mcpe\protocol\types\NoiseAlignmentType;

/**
 * @phpstan-extends TypeLayout<AttributeEnvironmentNoiseTransition>
 */
class AttributeEnvironmentNoiseTransitionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeEnvironmentNoiseTransition{
		$fromAttribute = $d->variant($source->getFromAttribute(), $d->getLayouts()->attributeValue);
		$toAttribute = $d->variant($source->getToAttribute(), $d->getLayouts()->attributeValue);
		$settings = $d->object($source->getSettings(), $d->getLayouts()->attributeEnvironmentNoiseTransitionSettings);

		return new AttributeEnvironmentNoiseTransition($fromAttribute, $toAttribute, $settings);
	}

	protected function createBlank() : AttributeEnvironmentNoiseTransition{
		return new AttributeEnvironmentNoiseTransition(new AttributeValueBool(false, ''), new AttributeValueBool(false, ''), new AttributeEnvironmentNoiseTransitionSettings(0, 0, CameraSetInstructionEaseType::LINEAR, '', 0, '', new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, 0)));
	}
}
