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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandParameterRawData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\CommandParameterRawDataLayout as Root;

/**
 * @phpstan-extends TypeLayout<CommandParameterRawData>
 */
#[OverridesLayout(Root::class)]
class CommandParameterRawDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CommandParameterRawData{
		$name = $d->string($source->getName());
		$typeInfo = $d->unsignedIntLE($source->getTypeInfo());
		$optional = $d->bool($source->isOptional());
		$flags = $d->unsignedByte($source->getFlags());

		return new CommandParameterRawData($name, $typeInfo, $optional, $flags);
	}

	protected function createBlank() : CommandParameterRawData{
		return new CommandParameterRawData('', 0, false, 0);
	}
}
