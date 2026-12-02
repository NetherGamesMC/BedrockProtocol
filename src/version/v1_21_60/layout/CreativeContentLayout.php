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

namespace pocketmine\network\mcpe\protocol\version\v1_21_60\layout;

use pocketmine\network\mcpe\protocol\CreativeContentPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\inventory\CreativeGroupEntry;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\CreativeContentLayout as Previous;

#[DescribesPacket(CreativeContentPacket::class)]
class CreativeContentLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->groups = $d->list($p->groups ?? null, static fn(PacketDescriber $d, ?CreativeGroupEntry $v) : CreativeGroupEntry => $d->object($v, $d->getLayouts()->creativeGroupEntry));
		parent::describe($d, $p);
	}
}
