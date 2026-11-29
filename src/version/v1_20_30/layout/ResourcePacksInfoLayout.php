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

namespace pocketmine\network\mcpe\protocol\version\v1_20_30\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ResourcePacksInfoPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\ResourcePacksInfoLayout as Previous;

#[DescribesPacket(ResourcePacksInfoPacket::class)]
class ResourcePacksInfoLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		parent::describe($d, $p);
		$this->describeCdnUrls($d, $p);
	}

	protected function describeCdnUrls(PacketDescriber $d, ResourcePacksInfoPacket $p) : void{
		$p->cdnUrls = $d->map($p->cdnUrls, static fn(PacketDescriber $d, ?string $packId) : string => $d->string($packId), static fn(PacketDescriber $d, ?string $url) : string => $d->string($url));
	}
}
