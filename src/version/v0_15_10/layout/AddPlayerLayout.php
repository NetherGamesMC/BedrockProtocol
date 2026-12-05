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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\AddPlayerPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AddPlayerPacket>
 */
#[DescribesPacket(AddPlayerPacket::class, id: 0x0a)]
final class AddPlayerLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->uuid = $d->uuidBE($p->uuid ?? null);
		$p->username = $d->string($p->username ?? null, self::describeLength(...));
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->position = $d->vector3BE($p->position ?? null);
		$p->motion = $d->vector3BE($p->motion ?? new Vector3(0, 0, 0));
		$p->yaw = $d->floatBE($p->yaw);
		$p->headYaw = $d->floatBE($p->headYaw);
		$p->pitch = $d->floatBE($p->pitch);
		$p->item = $d->object($p->item ?? null, $d->getLayouts()->itemStackWrapper);
		$p->metadata = $d->packedEntityMetadata($p->metadata);
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}
}
