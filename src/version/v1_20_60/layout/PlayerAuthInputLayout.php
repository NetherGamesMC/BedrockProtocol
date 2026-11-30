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

namespace pocketmine\network\mcpe\protocol\version\v1_20_60\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputFlags;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\PlayerAuthInputLayout as Previous;

#[DescribesPacket(PlayerAuthInputPacket::class)]
class PlayerAuthInputLayout extends Previous{

	protected function describeOptionals(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		parent::describeOptionals($d, $p);
		if($p->inputFlags->get(PlayerAuthInputFlags::IN_CLIENT_PREDICTED_VEHICLE)){
			$p->vehicleInfo = $d->object($p->vehicleInfo, $d->getLayouts()->playerAuthInputVehicleInfo);
		}
	}

	protected function describeInputFlags(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->inputFlags = $d->mapped(
			$p->inputFlags ?? null,
			static fn(PacketDescriber $d, ?BitSet $flags) : BitSet => $d->bitSet($flags, 64),
			self::normalizeFlags(...),
			fn(BitSet $flags) : BitSet => self::flagsWithParts($flags, $p, true)
		);
	}
}
