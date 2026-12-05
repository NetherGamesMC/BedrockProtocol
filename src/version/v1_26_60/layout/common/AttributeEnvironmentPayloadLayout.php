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

use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentConstant;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentNoiseTransition;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentPayload;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentPayloadType;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentTransition;

#[Variants(AttributeEnvironmentPayload::class, [
	AttributeEnvironmentPayloadType::CONSTANT => [AttributeEnvironmentConstant::class, AttributeEnvironmentConstantLayout::class],
	AttributeEnvironmentPayloadType::TRANSITION => [AttributeEnvironmentTransition::class, AttributeEnvironmentTransitionLayout::class],
	AttributeEnvironmentPayloadType::NOISE_TRANSITION => [AttributeEnvironmentNoiseTransition::class, AttributeEnvironmentNoiseTransitionLayout::class],
])]
final class AttributeEnvironmentPayloadLayout{

}
