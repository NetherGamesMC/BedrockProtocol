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
use pocketmine\network\mcpe\protocol\SpawnParticleEffectPacket;

/**
 * @phpstan-extends PacketLayout<SpawnParticleEffectPacket>
 */
#[DescribesPacket(SpawnParticleEffectPacket::class, id: SpawnParticleEffectPacket::NETWORK_ID)]
class SpawnParticleEffectLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->dimensionId = $d->unsignedByte($p->dimensionId);
		$p->actorUniqueId = $d->actorUniqueId($p->actorUniqueId);
		$p->position = $d->vector3($p->position ?? null);
		$p->particleName = $d->string($p->particleName ?? null);
		$p->molangVariablesJson = $d->optional($p->molangVariablesJson, static fn(PacketDescriber $d, ?string $item) : string => $d->string($item));
	}
}
