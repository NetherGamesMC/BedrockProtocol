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

use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AnimatePacket>
 */
#[DescribesPacket(AnimatePacket::class, id: AnimatePacket::NETWORK_ID)]
class AnimateLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->action = $d->signedVarInt($p->action ?? null);
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		if($p->action === AnimatePacket::ACTION_ROW_LEFT || $p->action === AnimatePacket::ACTION_ROW_RIGHT){
			$p->data = $d->floatLE($p->data);
		}
	}
}
