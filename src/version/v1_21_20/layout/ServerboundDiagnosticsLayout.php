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

namespace pocketmine\network\mcpe\protocol\version\v1_21_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ServerboundDiagnosticsPacket;

/**
 * @phpstan-extends PacketLayout<ServerboundDiagnosticsPacket>
 */
#[DescribesPacket(ServerboundDiagnosticsPacket::class, id: ServerboundDiagnosticsPacket::NETWORK_ID)]
class ServerboundDiagnosticsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$this->describeTimings($d, $p);
	}

	protected function describeTimings(PacketDescriber $d, ServerboundDiagnosticsPacket $p) : void{
		$p->avgFps = $d->floatLE($p->avgFps ?? null);
		$p->avgServerSimTickTimeMS = $d->floatLE($p->avgServerSimTickTimeMS ?? null);
		$p->avgClientSimTickTimeMS = $d->floatLE($p->avgClientSimTickTimeMS ?? null);
		$p->avgBeginFrameTimeMS = $d->floatLE($p->avgBeginFrameTimeMS ?? null);
		$p->avgInputTimeMS = $d->floatLE($p->avgInputTimeMS ?? null);
		$p->avgRenderTimeMS = $d->floatLE($p->avgRenderTimeMS ?? null);
		$p->avgEndFrameTimeMS = $d->floatLE($p->avgEndFrameTimeMS ?? null);
		$p->avgRemainderTimePercent = $d->floatLE($p->avgRemainderTimePercent ?? null);
		$p->avgUnaccountedTimePercent = $d->floatLE($p->avgUnaccountedTimePercent ?? null);
	}
}
