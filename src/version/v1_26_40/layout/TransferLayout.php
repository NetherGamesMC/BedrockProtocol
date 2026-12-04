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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\TransferPacket;
use pocketmine\network\mcpe\protocol\types\GatheringJoinInfo;
use pocketmine\network\mcpe\protocol\version\v1_21_30\layout\TransferLayout as Previous;

#[DescribesPacket(TransferPacket::class)]
class TransferLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->address = $d->string($p->address ?? null);
		$p->port = $d->unsignedShortLE($p->port);
		$p->reloadWorld = $d->bool($p->reloadWorld);
		$p->gatheringsConfig = $d->optional($p->gatheringsConfig, static fn(PacketDescriber $d, ?GatheringJoinInfo $info) : GatheringJoinInfo => $d->object($info, $d->getLayouts()->gatheringJoinInfo));
	}
}
