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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout;

use pocketmine\network\mcpe\protocol\ClientboundMatchmakingStatePacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\MatchmakingState;
use pocketmine\network\mcpe\protocol\types\MatchmakingStateOptions;

/**
 * @phpstan-extends PacketLayout<ClientboundMatchmakingStatePacket>
 */
#[DescribesPacket(ClientboundMatchmakingStatePacket::class, id: ClientboundMatchmakingStatePacket::NETWORK_ID)]
class ClientboundMatchmakingStateLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->state = $d->mapped($p->state ?? null, static fn(PacketDescriber $d, ?int $ordinal) : int => $d->unsignedByte($ordinal), static fn(int $ordinal) : MatchmakingState => MatchmakingState::fromOrdinal($ordinal), static fn(MatchmakingState $state) : int => $state->toOrdinal());
		$p->destinationName = $d->string($p->destinationName ?? null);
		$p->options = $d->optional(
			$p->options ?? null,
			static fn(PacketDescriber $d, ?MatchmakingStateOptions $item) : MatchmakingStateOptions => $d->object($item, $d->getLayouts()->matchmakingStateOptions)
		);
	}
}
