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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\AnimatePacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AnimatePacket>
 */
#[DescribesPacket(AnimatePacket::class, id: 0x27)]
final class AnimateLayout extends PacketLayout{

	private const ROWING_FLAG = 0x80;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->action = $d->unsignedByte($p->action ?? null);
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		if(($p->action & self::ROWING_FLAG) !== 0){
			$p->data = $d->floatBE($p->data);
		}
	}
}
