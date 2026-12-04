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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\UpdateClientOptionsPacket;
use pocketmine\network\mcpe\protocol\version\v1_21_70\layout\UpdateClientOptionsLayout as Previous;

#[DescribesPacket(UpdateClientOptionsPacket::class)]
class UpdateClientOptionsLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		parent::describe($d, $p);
		$p->filterProfanityChange = $d->optional($p->filterProfanityChange ?? null, static fn(PacketDescriber $d, ?bool $change) : bool => $d->bool($change));
	}
}
