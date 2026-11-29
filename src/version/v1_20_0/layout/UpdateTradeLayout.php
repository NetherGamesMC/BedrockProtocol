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
use pocketmine\network\mcpe\protocol\UpdateTradePacket;

/**
 * @phpstan-extends PacketLayout<UpdateTradePacket>
 */
#[DescribesPacket(UpdateTradePacket::class, id: UpdateTradePacket::NETWORK_ID)]
class UpdateTradeLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->windowId = $d->unsignedByte($p->windowId ?? null);
		$p->windowType = $d->unsignedByte($p->windowType);
		$p->windowSlotCount = $d->signedVarInt($p->windowSlotCount);
		$p->tradeTier = $d->signedVarInt($p->tradeTier ?? null);
		$p->traderActorUniqueId = $d->actorUniqueId($p->traderActorUniqueId ?? null);
		$p->playerActorUniqueId = $d->actorUniqueId($p->playerActorUniqueId ?? null);
		$p->displayName = $d->string($p->displayName ?? null);
		$p->isV2Trading = $d->bool($p->isV2Trading ?? null);
		$p->isEconomyTrading = $d->bool($p->isEconomyTrading ?? null);
		$p->offers = $d->compoundNbt($p->offers ?? null);
	}
}
