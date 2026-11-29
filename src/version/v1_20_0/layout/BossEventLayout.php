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

use pocketmine\network\mcpe\protocol\BossEventPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\BossBarColor;
use pocketmine\network\mcpe\protocol\types\BossBarOverlay;

/**
 * @phpstan-extends PacketLayout<BossEventPacket>
 */
#[DescribesPacket(BossEventPacket::class, id: BossEventPacket::NETWORK_ID)]
class BossEventLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->bossActorUniqueId = $d->actorUniqueId($p->bossActorUniqueId ?? null);
		$p->eventType = $d->unsignedVarInt($p->eventType ?? null);
		switch($p->eventType){
			case BossEventPacket::TYPE_REGISTER_PLAYER:
			case BossEventPacket::TYPE_UNREGISTER_PLAYER:
			case BossEventPacket::TYPE_QUERY:
				$p->playerActorUniqueId = $d->actorUniqueId($p->playerActorUniqueId);
				break;
			case BossEventPacket::TYPE_SHOW:
				$this->describeTitle($d, $p);
				$p->healthPercent = $d->floatLE($p->healthPercent);
			case BossEventPacket::TYPE_PROPERTIES:
				$p->darkenScreen = $d->mapped($p->darkenScreen, static fn(PacketDescriber $d, ?int $raw) : int => $d->unsignedShortLE($raw), self::darkenScreenFromWire(...), self::darkenScreenToWire(...));
			case BossEventPacket::TYPE_TEXTURE:
				$p->color = BossBarColor::fromPacket($d->unsignedVarInt($p->color->value));
				$p->overlay = BossBarOverlay::fromPacket($d->unsignedVarInt($p->overlay->value));
				break;
			case BossEventPacket::TYPE_HEALTH_PERCENT:
				$p->healthPercent = $d->floatLE($p->healthPercent);
				break;
			case BossEventPacket::TYPE_TITLE:
				$this->describeTitle($d, $p);
				break;
			default:
				break;
		}
	}

	protected function describeTitle(PacketDescriber $d, BossEventPacket $p) : void{
		$p->title = $d->string($p->title);
	}

	private static function darkenScreenFromWire(int $raw) : bool{
		return match($raw){
			0 => false,
			1 => true,
			default => throw new InvalidPacketDataException("Invalid darkenScreen value $raw"),
		};
	}

	private static function darkenScreenToWire(bool $darkenScreen) : int{
		return $darkenScreen ? 1 : 0;
	}
}
