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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ResourcePackDataInfoPacket;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackType;

/**
 * @phpstan-extends PacketLayout<ResourcePackDataInfoPacket>
 */
#[DescribesPacket(ResourcePackDataInfoPacket::class, id: ResourcePackDataInfoPacket::NETWORK_ID)]
class ResourcePackDataInfoLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->packId = $d->string($p->packId ?? null);
		$p->maxChunkSize = $d->unsignedIntLE($p->maxChunkSize ?? null);
		$p->chunkCount = $d->unsignedIntLE($p->chunkCount ?? null);
		$p->compressedPackSize = $d->unsignedLongLE($p->compressedPackSize ?? null);
		$p->sha256 = $d->string($p->sha256 ?? null);
		$p->isPremium = $d->bool($p->isPremium);
		$p->packType = ResourcePackType::fromPacket($d->unsignedByte($p->packType->value));
	}
}
