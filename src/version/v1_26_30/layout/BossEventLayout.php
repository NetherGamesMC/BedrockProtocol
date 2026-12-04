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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout;

use pocketmine\network\mcpe\protocol\BossEventPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\BossBarColor;
use pocketmine\network\mcpe\protocol\types\BossBarOverlay;

/**
 * @phpstan-extends PacketLayout<BossEventPacket>
 */
#[DescribesPacket(BossEventPacket::class)]
class BossEventLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->bossActorUniqueId = $d->actorUniqueId($p->bossActorUniqueId ?? null);
		$p->playerActorUniqueId = $d->actorUniqueId($p->playerActorUniqueId);
		$p->eventType = $d->unsignedByte($p->eventType ?? null);
		$p->title = $d->string($p->title);
		$p->filteredTitle = $d->string($p->filteredTitle);
		$p->healthPercent = $d->floatLE($p->healthPercent);
		$p->color = BossBarColor::fromPacket($d->unsignedByte($p->color->value));
		$p->overlay = BossBarOverlay::fromPacket($d->unsignedByte($p->overlay->value));
	}
}
