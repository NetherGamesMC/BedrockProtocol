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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout;

use pocketmine\network\mcpe\protocol\ClientboundTextureShiftPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\TextureShiftAction;

/**
 * @phpstan-extends PacketLayout<ClientboundTextureShiftPacket>
 */
#[DescribesPacket(ClientboundTextureShiftPacket::class, id: ClientboundTextureShiftPacket::NETWORK_ID)]
class ClientboundTextureShiftLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actionId = TextureShiftAction::fromPacket($d->unsignedByte(($p->actionId ?? null)?->value));
		$p->collectionName = $d->string($p->collectionName ?? null);
		$p->fromStep = $d->string($p->fromStep ?? null);
		$p->toStep = $d->string($p->toStep ?? null);
		$p->allSteps = $d->list($p->allSteps ?? null, static fn(PacketDescriber $d, ?string $item) : string => $d->string($item));
		$p->currentLengthTicks = $d->unsignedVarLong($p->currentLengthTicks ?? null);
		$p->totalLengthTicks = $d->unsignedVarLong($p->totalLengthTicks ?? null);
		$p->enabled = $d->bool($p->enabled ?? null);
	}
}
