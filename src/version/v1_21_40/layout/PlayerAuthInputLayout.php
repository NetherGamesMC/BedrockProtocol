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

namespace pocketmine\network\mcpe\protocol\version\v1_21_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_60\layout\PlayerAuthInputLayout as Previous;

#[DescribesPacket(PlayerAuthInputPacket::class)]
class PlayerAuthInputLayout extends Previous{

	protected function describeLook(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->interactRotation = $d->vector2($p->interactRotation ?? null);
	}

	protected function describeTail(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->cameraOrientation = $d->vector3($p->cameraOrientation ?? null);
	}
}
