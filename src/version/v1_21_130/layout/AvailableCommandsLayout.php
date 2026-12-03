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

namespace pocketmine\network\mcpe\protocol\version\v1_21_130\layout;

use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandEnumRawData;
use pocketmine\network\mcpe\protocol\version\v1_20_10\layout\AvailableCommandsLayout as Previous;

#[DescribesPacket(AvailableCommandsPacket::class)]
class AvailableCommandsLayout extends Previous{

	protected function describeEnum(PacketDescriber $d, ?CommandEnumRawData $enum, int $valueListSize) : CommandEnumRawData{
		$name = $d->string($enum?->getName());
		$valueIndexes = $d->list($enum?->getValueIndexes(), static fn(PacketDescriber $d, ?int $index) : int => $d->unsignedIntLE($index));

		return new CommandEnumRawData($name, $valueIndexes);
	}
}
