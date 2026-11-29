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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\ParameterKeyframeValue;

/**
 * @phpstan-extends TypeLayout<ParameterKeyframeValue>
 */
class ParameterKeyframeValueLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ParameterKeyframeValue{
		return new ParameterKeyframeValue(
			$d->floatLE($source->getTime()),
			$d->vector3($source->getValue())
		);
	}

	protected function createBlank() : ParameterKeyframeValue{
		return new ParameterKeyframeValue(0.0, new Vector3(0, 0, 0));
	}
}
