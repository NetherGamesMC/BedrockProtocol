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
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironment;
use pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common\AttributeEnvironmentLayout as Root;

#[OverridesLayout(Root::class)]
class AttributeEnvironmentLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : AttributeEnvironment{
		$name = $d->string($source->getName());
		$payload = $d->variant($source->getPayload(), $d->getLayouts()->attributeEnvironmentPayload);

		return new AttributeEnvironment($name, $payload);
	}
}
