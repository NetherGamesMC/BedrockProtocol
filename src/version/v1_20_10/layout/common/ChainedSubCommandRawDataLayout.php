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

namespace pocketmine\network\mcpe\protocol\version\v1_20_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\command\raw\ChainedSubCommandRawData;
use pocketmine\network\mcpe\protocol\types\command\raw\ChainedSubCommandValueRawData;

/**
 * @phpstan-extends TypeLayout<ChainedSubCommandRawData>
 */
class ChainedSubCommandRawDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ChainedSubCommandRawData{
		$name = $d->string($source->getName());
		$valueData = $d->list($source->getValueData(), static fn(PacketDescriber $d, ?ChainedSubCommandValueRawData $v) : ChainedSubCommandValueRawData => $d->object($v, $d->getLayouts()->chainedSubCommandValueRawData));

		return new ChainedSubCommandRawData($name, $valueData);
	}

	protected function createBlank() : ChainedSubCommandRawData{
		return new ChainedSubCommandRawData('', []);
	}
}
