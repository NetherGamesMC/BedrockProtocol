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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\TelemetryEventPacket;
use pocketmine\network\mcpe\protocol\types\telemetry\AchievementAwardedTelemetryData;
use pocketmine\network\mcpe\protocol\types\telemetry\CauldronUsedTelemetryData;
use pocketmine\network\mcpe\protocol\types\telemetry\EntityInteractTelemetryData;
use pocketmine\network\mcpe\protocol\types\telemetry\MobKilledTelemetryData;
use pocketmine\network\mcpe\protocol\types\telemetry\PortalBuiltTelemetryData;
use pocketmine\network\mcpe\protocol\types\telemetry\PortalUsedTelemetryData;
use pocketmine\network\mcpe\protocol\types\telemetry\TelemetryEventData;
use pocketmine\network\mcpe\protocol\types\telemetry\TelemetryEventType;

/**
 * @phpstan-extends PacketLayout<TelemetryEventPacket>
 */
#[DescribesPacket(TelemetryEventPacket::class, id: 0x39)]
final class TelemetryEventLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorUniqueId = $d->signedLongBE($p->actorUniqueId);
		$p->eventType = $d->signedIntBE($p->eventType ?? null);
		$p->usePlayerId = $d->bool($p->usePlayerId);
		$p->data = $this->describeData($d, $p);
	}

	private function describeData(PacketDescriber $d, TelemetryEventPacket $p) : ?TelemetryEventData{
		if($p->data !== null && $p->data->getTypeId() !== $p->eventType){
			throw new InvalidPacketDataException("The values of the event are the ones of type " . $p->data->getTypeId() . ", not of type $p->eventType");
		}
		return match($p->eventType){
			TelemetryEventType::ACHIEVEMENT_AWARDED => $d->object($p->data instanceof AchievementAwardedTelemetryData ? $p->data : null, $d->getLayouts()->achievementAwardedTelemetryData),
			TelemetryEventType::ENTITY_INTERACT => $d->object($p->data instanceof EntityInteractTelemetryData ? $p->data : null, $d->getLayouts()->entityInteractTelemetryData),
			TelemetryEventType::PORTAL_BUILT => $d->object($p->data instanceof PortalBuiltTelemetryData ? $p->data : null, $d->getLayouts()->portalBuiltTelemetryData),
			TelemetryEventType::PORTAL_USED => $d->object($p->data instanceof PortalUsedTelemetryData ? $p->data : null, $d->getLayouts()->portalUsedTelemetryData),
			TelemetryEventType::MOB_KILLED => $d->object($p->data instanceof MobKilledTelemetryData ? $p->data : null, $d->getLayouts()->mobKilledTelemetryData),
			TelemetryEventType::CAULDRON_USED => $d->object($p->data instanceof CauldronUsedTelemetryData ? $p->data : null, $d->getLayouts()->cauldronUsedTelemetryData),
			default => null,
		};
	}
}
