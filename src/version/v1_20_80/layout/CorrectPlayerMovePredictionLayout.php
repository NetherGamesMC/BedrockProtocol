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

namespace pocketmine\network\mcpe\protocol\version\v1_20_80\layout;

use pocketmine\network\mcpe\protocol\CorrectPlayerMovePredictionPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<CorrectPlayerMovePredictionPacket>
 */
#[DescribesPacket(CorrectPlayerMovePredictionPacket::class)]
class CorrectPlayerMovePredictionLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->predictionType = $d->unsignedByte($p->predictionType ?? null);
		$p->position = $d->vector3($p->position ?? null);
		$p->delta = $d->vector3($p->delta ?? null);
		if($p->predictionType === CorrectPlayerMovePredictionPacket::PREDICTION_TYPE_VEHICLE){
			$this->describeVehicle($d, $p);
		}
		$p->onGround = $d->bool($p->onGround ?? null);
		$p->tick = $d->unsignedVarLong($p->tick ?? null);
	}

	protected function describeVehicle(PacketDescriber $d, CorrectPlayerMovePredictionPacket $p) : void{
		$p->vehicleRotation = $d->vector2($p->vehicleRotation ?? null);
	}
}
