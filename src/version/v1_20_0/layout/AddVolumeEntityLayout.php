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

use pocketmine\network\mcpe\protocol\AddVolumeEntityPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AddVolumeEntityPacket>
 */
#[DescribesPacket(AddVolumeEntityPacket::class, id: AddVolumeEntityPacket::NETWORK_ID)]
class AddVolumeEntityLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->entityNetId = $d->unsignedVarInt($p->entityNetId ?? null);
		$p->data = $d->compoundNbt($p->data ?? null);
		$p->jsonIdentifier = $d->string($p->jsonIdentifier ?? null);
		$p->instanceName = $d->string($p->instanceName ?? null);
		$p->minBound = $d->blockPosition($p->minBound ?? null, false);
		$p->maxBound = $d->blockPosition($p->maxBound ?? null, false);
		$p->dimension = $d->signedVarInt($p->dimension ?? null);
		$p->engineVersion = $d->string($p->engineVersion ?? null);
	}
}
