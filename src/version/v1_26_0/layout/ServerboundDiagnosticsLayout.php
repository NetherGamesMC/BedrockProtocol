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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ServerboundDiagnosticsPacket;
use pocketmine\network\mcpe\protocol\types\MemoryCategoryCounter;
use pocketmine\network\mcpe\protocol\version\v1_21_20\layout\ServerboundDiagnosticsLayout as Previous;

#[DescribesPacket(ServerboundDiagnosticsPacket::class)]
class ServerboundDiagnosticsLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		parent::describe($d, $p);
		$this->describeMemory($d, $p);
	}

	protected function describeMemory(PacketDescriber $d, ServerboundDiagnosticsPacket $p) : void{
		$p->memoryCategoryValues = $d->list($p->memoryCategoryValues, static fn(PacketDescriber $d, ?MemoryCategoryCounter $v) : MemoryCategoryCounter => $d->object($v, $d->getLayouts()->memoryCategoryCounter));
	}
}
