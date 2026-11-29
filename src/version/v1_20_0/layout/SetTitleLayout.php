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
use pocketmine\network\mcpe\protocol\SetTitlePacket;

/**
 * @phpstan-extends PacketLayout<SetTitlePacket>
 */
#[DescribesPacket(SetTitlePacket::class, id: SetTitlePacket::NETWORK_ID)]
class SetTitleLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->type = $d->signedVarInt($p->type ?? null);
		$p->text = $d->string($p->text);
		$p->fadeInTime = $d->signedVarInt($p->fadeInTime);
		$p->stayTime = $d->signedVarInt($p->stayTime);
		$p->fadeOutTime = $d->signedVarInt($p->fadeOutTime);
		$p->xuid = $d->string($p->xuid);
		$p->platformOnlineId = $d->string($p->platformOnlineId);
	}
}
