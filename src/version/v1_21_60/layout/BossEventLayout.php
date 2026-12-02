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

use pocketmine\network\mcpe\protocol\BossEventPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\BossEventLayout as Previous;

#[DescribesPacket(BossEventPacket::class)]
class BossEventLayout extends Previous{
	protected function describeTitle(PacketDescriber $d, BossEventPacket $p) : void{
		$p->title = $d->string($p->title);
		$p->filteredTitle = $d->string($p->filteredTitle);
	}
}
