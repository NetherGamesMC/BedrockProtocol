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

namespace pocketmine\network\mcpe\protocol\version\v1_20_10\layout;

use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\command\raw\ChainedSubCommandRawData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\AvailableCommandsLayout as Previous;

#[DescribesPacket(AvailableCommandsPacket::class)]
class AvailableCommandsLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->enumValues = $d->list($p->enumValues, static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$p->chainedSubCommandValues = $d->list($p->chainedSubCommandValues, static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$p->postfixes = $d->list($p->postfixes, static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$this->describeEnums($d, $p);
		$p->chainedSubCommandData = $d->list($p->chainedSubCommandData, static fn(PacketDescriber $d, ?ChainedSubCommandRawData $v) : ChainedSubCommandRawData => $d->object($v, $d->getLayouts()->chainedSubCommandRawData));
		$this->describeCommands($d, $p);
	}
}
