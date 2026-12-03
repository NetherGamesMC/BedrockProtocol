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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InteractPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<InteractPacket>
 */
#[DescribesPacket(InteractPacket::class)]
class InteractLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->action = $d->unsignedByte($p->action ?? null);
		$p->targetActorRuntimeId = $d->actorRuntimeId($p->targetActorRuntimeId ?? null);
		$p->position = $d->optional($p->position, static fn(PacketDescriber $d, ?Vector3 $position) : Vector3 => $d->vector3($position));
	}
}
