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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\EmoteType;
use pocketmine\network\mcpe\protocol\types\PassengerOfBlockData;

/**
 * @phpstan-extends TypeLayout<PassengerOfBlockData>
 */
class PassengerOfBlockDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PassengerOfBlockData{
		return new PassengerOfBlockData(
			$d->blockPosition($source->getBlockPos()),
			$d->vector3($source->getOffset()),
			$d->floatLE($source->getRotation()),
			$d->floatLE($source->getRotationLimit()),
			EmoteType::fromPacket($d->unsignedByte($source->getEmoteType()->value))
		);
	}

	protected function createBlank() : PassengerOfBlockData{
		return new PassengerOfBlockData(new BlockPosition(0, 0, 0), new Vector3(0, 0, 0), 0.0, 0.0, EmoteType::STANDING);
	}
}
