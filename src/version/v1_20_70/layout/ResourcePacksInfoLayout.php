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

namespace pocketmine\network\mcpe\protocol\version\v1_20_70\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ResourcePacksInfoPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_30\layout\ResourcePacksInfoLayout as Previous;

#[DescribesPacket(ResourcePacksInfoPacket::class)]
class ResourcePacksInfoLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mustAccept = $d->bool($p->mustAccept);
		$p->hasAddons = $d->bool($p->hasAddons);
		$p->hasScripts = $d->bool($p->hasScripts);
		$this->describeBehaviorPacks($d, $p);
		$this->describeResourcePacks($d, $p);
		$this->describeCdnUrls($d, $p);
	}

}
