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
use pocketmine\network\mcpe\protocol\PlayerActionPacket;

/**
 * @phpstan-extends PacketLayout<PlayerActionPacket>
 */
#[DescribesPacket(PlayerActionPacket::class, id: PlayerActionPacket::NETWORK_ID)]
class PlayerActionLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->action = $d->signedVarInt($p->action ?? null);
		$p->blockPosition = $d->blockPosition($p->blockPosition ?? null, false);
		$p->resultPosition = $d->blockPosition($p->resultPosition ?? null, false);
		$p->face = $d->signedVarInt($p->face ?? null);
	}
}
