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
use pocketmine\network\mcpe\protocol\PlayerArmorDamagePacket;
use pocketmine\network\mcpe\protocol\types\ArmorSlot;
use pocketmine\network\mcpe\protocol\types\ArmorSlotAndDamagePair;

/**
 * @phpstan-extends PacketLayout<PlayerArmorDamagePacket>
 */
#[DescribesPacket(PlayerArmorDamagePacket::class, id: PlayerArmorDamagePacket::NETWORK_ID)]
class PlayerArmorDamageLayout extends PacketLayout{
	protected const SLOTS = [
		0 => ArmorSlot::HEAD,
		1 => ArmorSlot::TORSO,
		2 => ArmorSlot::LEGS,
		3 => ArmorSlot::FEET,
	];

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->armorSlotAndDamagePairs = $this->describePairs($d, $p->armorSlotAndDamagePairs);
	}

	/**
	 * @param ArmorSlotAndDamagePair[] $pairs
	 * @phpstan-param list<ArmorSlotAndDamagePair> $pairs
	 * @return ArmorSlotAndDamagePair[]
	 * @phpstan-return list<ArmorSlotAndDamagePair>
	 */
	protected function describePairs(PacketDescriber $d, array $pairs) : array{
		$flags = $d->unsignedByte(self::flagsOf($pairs));
		$result = [];
		foreach(static::SLOTS as $bit => $slot){
			if(($flags & (1 << $bit)) !== 0){
				$result[] = new ArmorSlotAndDamagePair($slot, $d->signedVarInt(self::damageOf($pairs, $slot)));
			}
		}
		return $result;
	}

	/**
	 * @param ArmorSlotAndDamagePair[] $pairs
	 * @phpstan-param list<ArmorSlotAndDamagePair> $pairs
	 */
	private static function flagsOf(array $pairs) : int{
		$flags = 0;
		foreach(static::SLOTS as $bit => $slot){
			if(self::damageOf($pairs, $slot) !== null){
				$flags |= 1 << $bit;
			}
		}
		return $flags;
	}

	/**
	 * @param ArmorSlotAndDamagePair[] $pairs
	 * @phpstan-param list<ArmorSlotAndDamagePair> $pairs
	 */
	private static function damageOf(array $pairs, ArmorSlot $slot) : ?int{
		foreach($pairs as $pair){
			if($pair->getSlot() === $slot){
				return $pair->getDamage();
			}
		}
		return null;
	}
}
