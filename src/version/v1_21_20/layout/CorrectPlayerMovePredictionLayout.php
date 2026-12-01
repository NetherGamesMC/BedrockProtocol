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

use pocketmine\network\mcpe\protocol\CorrectPlayerMovePredictionPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_80\layout\CorrectPlayerMovePredictionLayout as Previous;

#[DescribesPacket(CorrectPlayerMovePredictionPacket::class)]
class CorrectPlayerMovePredictionLayout extends Previous{
	protected function describeVehicle(PacketDescriber $d, CorrectPlayerMovePredictionPacket $p) : void{
		parent::describeVehicle($d, $p);
		$p->vehicleAngularVelocity = $d->optional($p->vehicleAngularVelocity ?? null, static fn(PacketDescriber $d, ?float $velocity) : float => $d->floatLE($velocity));
	}
}
