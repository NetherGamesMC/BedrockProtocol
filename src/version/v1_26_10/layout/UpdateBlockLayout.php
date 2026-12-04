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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\UpdateBlockPacket;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\UpdateBlockLayout as Previous;

/**
 * @phpstan-template T of UpdateBlockPacket
 * @phpstan-extends Previous<T>
 */
#[DescribesPacket(UpdateBlockPacket::class)]
class UpdateBlockLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->blockPosition = $d->blockPosition($p->blockPosition ?? null);
		$p->blockRuntimeId = $d->unsignedVarInt($p->blockRuntimeId ?? null);
		$p->flags = $d->unsignedVarInt($p->flags);
		$p->dataLayerId = $d->unsignedVarInt($p->dataLayerId);
	}
}
