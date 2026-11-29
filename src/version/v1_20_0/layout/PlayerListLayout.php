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
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\DescribesLegacyTrustedSkinFlag;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerListPacket;
use pocketmine\network\mcpe\protocol\types\PlayerListEntry;

/**
 * @phpstan-extends PacketLayout<PlayerListPacket>
 */
#[DescribesPacket(PlayerListPacket::class, id: PlayerListPacket::NETWORK_ID)]
class PlayerListLayout extends PacketLayout{
	use DescribesLegacyTrustedSkinFlag;

	private const TYPE_ADD = 0;
	private const TYPE_REMOVE = 1;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$type = $d->unsignedByte(self::typeOf($p->entries));
		$p->entries = $this->describeEntries($d, $type, $p->entries);
	}

	/**
	 * @param PlayerListEntry[] $entries
	 * @phpstan-param list<PlayerListEntry> $entries
	 */
	private static function typeOf(array $entries) : int{
		$additions = 0;
		$removals = 0;
		foreach($entries as $entry){
			match($entry->type){
				PlayerListPacket::TYPE_ADD => ++$additions,
				PlayerListPacket::TYPE_REMOVE => ++$removals,
				default => throw new \InvalidArgumentException("Unknown player list entry type $entry->type"),
			};
		}
		if($additions > 0 && $removals > 0){
			throw new \InvalidArgumentException("Cannot mix added and removed player list entries in one packet for protocols older than 1.26.40");
		}
		return $removals > 0 ? self::TYPE_REMOVE : self::TYPE_ADD;
	}

	/**
	 * @param PlayerListEntry[] $entries
	 * @phpstan-param list<PlayerListEntry> $entries
	 * @return PlayerListEntry[]
	 * @phpstan-return list<PlayerListEntry>
	 */
	protected function describeEntries(PacketDescriber $d, int $type, array $entries) : array{
		return match($type){
			self::TYPE_ADD => $this->describeAdditions($d, $entries),
			self::TYPE_REMOVE => $d->list(
				$entries,
				static fn(PacketDescriber $d, ?PlayerListEntry $entry) : PlayerListEntry => PlayerListEntry::createRemovalEntry($d->uuid($entry?->uuid)),
				null,
				PHP_INT_MAX,
				16
			),
			default => throw new InvalidPacketDataException("Unknown player list type $type"),
		};
	}

	/**
	 * @param PlayerListEntry[] $entries
	 * @phpstan-param list<PlayerListEntry> $entries
	 * @return PlayerListEntry[]
	 * @phpstan-return list<PlayerListEntry>
	 */
	private function describeAdditions(PacketDescriber $d, array $entries) : array{
		$entries = $d->list(
			$entries,
			static fn(PacketDescriber $d, ?PlayerListEntry $entry) : PlayerListEntry => $d->object($entry, $d->getLayouts()->playerListEntry),
			null,
			PHP_INT_MAX,
			30
		);
		foreach($entries as $entry){
			$this->describeTrustedSkinFlag($d, $entry->skinData);
		}
		return $entries;
	}
}
