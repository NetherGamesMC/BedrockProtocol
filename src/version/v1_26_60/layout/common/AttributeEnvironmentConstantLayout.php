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
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentConstant;
use pocketmine\network\mcpe\protocol\types\AttributeValueBool;

/**
 * @phpstan-extends TypeLayout<AttributeEnvironmentConstant>
 */
class AttributeEnvironmentConstantLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeEnvironmentConstant{
		$attribute = $d->variant($source->getAttribute(), $d->getLayouts()->attributeValue);

		return new AttributeEnvironmentConstant($attribute);
	}

	protected function createBlank() : AttributeEnvironmentConstant{
		return new AttributeEnvironmentConstant(new AttributeValueBool(false, ''));
	}
}
