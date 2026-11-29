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

use pocketmine\network\mcpe\protocol\AnimateEntityPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AnimateEntityPacket>
 */
#[DescribesPacket(AnimateEntityPacket::class, id: AnimateEntityPacket::NETWORK_ID)]
class AnimateEntityLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->animation = $d->string($p->animation ?? null);
		$p->nextState = $d->string($p->nextState ?? null);
		$p->stopExpression = $d->string($p->stopExpression ?? null);
		$p->stopExpressionVersion = $d->signedIntLE($p->stopExpressionVersion ?? null);
		$p->controller = $d->string($p->controller ?? null);
		$p->blendOutTime = $d->floatLE($p->blendOutTime ?? null);
		$p->actorRuntimeIds = $d->list($p->actorRuntimeIds ?? null, static fn(PacketDescriber $d, ?int $item) : int => $d->actorRuntimeId($item));
	}
}
