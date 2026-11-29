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

use pocketmine\network\mcpe\protocol\CameraShakePacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<CameraShakePacket>
 */
#[DescribesPacket(CameraShakePacket::class, id: CameraShakePacket::NETWORK_ID)]
class CameraShakeLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->intensity = $d->floatLE($p->intensity ?? null);
		$p->duration = $d->floatLE($p->duration ?? null);
		$p->shakeType = $d->unsignedByte($p->shakeType ?? null);
		$p->shakeAction = $d->unsignedByte($p->shakeAction ?? null);
	}
}
