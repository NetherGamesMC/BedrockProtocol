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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ServerboundDiagnosticsPacket;
use pocketmine\network\mcpe\protocol\types\EntityDiagnosticTimingInfo;
use pocketmine\network\mcpe\protocol\types\SystemDiagnosticTimingInfo;
use pocketmine\network\mcpe\protocol\version\v1_26_0\layout\ServerboundDiagnosticsLayout as Previous;

#[DescribesPacket(ServerboundDiagnosticsPacket::class)]
class ServerboundDiagnosticsLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		parent::describe($d, $p);
		$this->describeTimingInfos($d, $p);
	}

	protected function describeTimingInfos(PacketDescriber $d, ServerboundDiagnosticsPacket $p) : void{
		$p->entityDiagnostics = $d->list($p->entityDiagnostics, static fn(PacketDescriber $d, ?EntityDiagnosticTimingInfo $v) : EntityDiagnosticTimingInfo => $d->object($v, $d->getLayouts()->entityDiagnosticTimingInfo));
		$p->systemDiagnostics = $d->list($p->systemDiagnostics, static fn(PacketDescriber $d, ?SystemDiagnosticTimingInfo $v) : SystemDiagnosticTimingInfo => $d->object($v, $d->getLayouts()->systemDiagnosticTimingInfo));
	}
}
