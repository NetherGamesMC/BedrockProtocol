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
use pocketmine\network\mcpe\protocol\UpdateSoftEnumPacket;

/**
 * @phpstan-extends PacketLayout<UpdateSoftEnumPacket>
 */
#[DescribesPacket(UpdateSoftEnumPacket::class, id: UpdateSoftEnumPacket::NETWORK_ID)]
class UpdateSoftEnumLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->enumName = $d->string($p->enumName ?? null);
		$p->values = $d->list($p->values, static fn(PacketDescriber $d, ?string $item) : string => $d->string($item));
		$p->type = $d->unsignedByte($p->type ?? null);
	}
}
