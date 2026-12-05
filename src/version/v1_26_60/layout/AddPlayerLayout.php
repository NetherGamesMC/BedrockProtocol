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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\AddPlayerPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\entity\EntityLink;
use pocketmine\network\mcpe\protocol\types\GameMode;
use pocketmine\network\mcpe\protocol\types\PassengerOfBlockData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\AddPlayerLayout as Previous;

#[DescribesPacket(AddPlayerPacket::class)]
class AddPlayerLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->uuid = $d->uuid($p->uuid ?? null);
		$p->username = $d->string($p->username ?? null);
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->platformChatId = $d->string($p->platformChatId);
		$p->position = $d->vector3($p->position ?? null);
		$p->motion = $d->vector3($p->motion ?? new Vector3(0, 0, 0));
		$p->pitch = $d->floatLE($p->pitch);
		$p->yaw = $d->floatLE($p->yaw);
		$p->headYaw = $d->floatLE($p->headYaw);
		$p->item = $d->object($p->item ?? null, $d->getLayouts()->itemStackWrapper);
		$p->gameMode = GameMode::fromPacket($d->signedVarInt(($p->gameMode ?? null)?->value));
		$p->metadata = $this->describeEntityMetadata($d, $p->metadata);
		$p->syncedProperties = $d->object($p->syncedProperties ?? null, $d->getLayouts()->propertySyncData);
		$p->abilities = $d->object($p->abilities ?? null, $d->getLayouts()->abilitiesData);
		$p->links = $d->list($p->links, static fn(PacketDescriber $d, ?EntityLink $item) : EntityLink => $d->object($item, $d->getLayouts()->entityLink), null, PHP_INT_MAX, 1);
		$p->passengerBlockData = $d->optional($p->passengerBlockData, static fn(PacketDescriber $d, ?PassengerOfBlockData $data) : PassengerOfBlockData => $d->object($data, $d->getLayouts()->passengerOfBlockData));
		$p->deviceId = $d->string($p->deviceId);
		$p->buildPlatform = $d->signedIntLE($p->buildPlatform);
	}
}
