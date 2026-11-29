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
use pocketmine\network\mcpe\protocol\NpcDialoguePacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<NpcDialoguePacket>
 */
#[DescribesPacket(NpcDialoguePacket::class, id: NpcDialoguePacket::NETWORK_ID)]
class NpcDialogueLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->npcActorUniqueId = $d->signedLongLE($p->npcActorUniqueId ?? null);
		$p->actionType = $d->signedVarInt($p->actionType ?? null);
		$p->dialogue = $d->string($p->dialogue ?? null);
		$p->sceneName = $d->string($p->sceneName ?? null);
		$p->npcName = $d->string($p->npcName ?? null);
		$p->actionJson = $d->string($p->actionJson ?? null);
	}
}
