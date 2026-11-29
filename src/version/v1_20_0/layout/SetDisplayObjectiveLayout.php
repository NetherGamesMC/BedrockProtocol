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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;

/**
 * @phpstan-extends PacketLayout<SetDisplayObjectivePacket>
 */
#[DescribesPacket(SetDisplayObjectivePacket::class, id: SetDisplayObjectivePacket::NETWORK_ID)]
class SetDisplayObjectiveLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->displaySlot = $d->string($p->displaySlot ?? null);
		$p->objectiveName = $d->string($p->objectiveName ?? null);
		$p->displayName = $d->string($p->displayName ?? null);
		$p->criteriaName = $d->string($p->criteriaName ?? null);
		$p->sortOrder = $d->signedVarInt($p->sortOrder ?? null);
	}
}
