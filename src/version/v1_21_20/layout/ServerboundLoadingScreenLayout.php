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

namespace pocketmine\network\mcpe\protocol\version\v1_21_20\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ServerboundLoadingScreenPacket;
use pocketmine\network\mcpe\protocol\types\hud\LoadingScreenType;

/**
 * @phpstan-extends PacketLayout<ServerboundLoadingScreenPacket>
 */
#[DescribesPacket(ServerboundLoadingScreenPacket::class, id: ServerboundLoadingScreenPacket::NETWORK_ID)]
class ServerboundLoadingScreenLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->loadingScreenType = LoadingScreenType::fromPacket($d->signedVarInt(($p->loadingScreenType ?? null)?->value));
		$p->loadingScreenId = $d->optional($p->loadingScreenId, static fn(PacketDescriber $d, ?int $item) : int => $d->unsignedIntLE($item));
	}
}
