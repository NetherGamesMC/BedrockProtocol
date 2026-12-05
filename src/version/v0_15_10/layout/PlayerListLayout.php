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
use pocketmine\network\mcpe\protocol\PlayerListPacket;
use pocketmine\network\mcpe\protocol\types\PlayerListEntry;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;
use const PHP_INT_MAX;

/**
 * @phpstan-extends PacketLayout<PlayerListPacket>
 */
#[DescribesPacket(PlayerListPacket::class, id: 0x38)]
final class PlayerListLayout extends PacketLayout{

	private const ADDITION = 0;
	private const REMOVAL = 1;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->entries = $d->mapped($p->entries, self::describeEntries(...), self::decodeEntries(...), self::encodeEntries(...));
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	/**
	 * @param array{int, list<PlayerListEntry>}|null $wire
	 * @return array{int, list<PlayerListEntry>}
	 */
	private static function describeEntries(PacketDescriber $d, ?array $wire) : array{
		$type = $d->unsignedByte($wire[0] ?? null);
		$entries = match($type){
			self::ADDITION => $d->list($wire[1] ?? null, self::describeAddition(...), self::describeCount(...), PHP_INT_MAX, 30),
			self::REMOVAL => $d->list($wire[1] ?? null, self::describeRemoval(...), self::describeCount(...), PHP_INT_MAX, 16),
			default => throw new InvalidPacketDataException("Unknown player list type $type"),
		};
		return [$type, $entries];
	}

	/**
	 * @param array{int, list<PlayerListEntry>} $wire
	 * @return PlayerListEntry[]
	 * @phpstan-return list<PlayerListEntry>
	 */
	private static function decodeEntries(array $wire) : array{
		return $wire[1];
	}

	/**
	 * @param PlayerListEntry[] $entries
	 * @phpstan-param list<PlayerListEntry> $entries
	 * @return array{int, list<PlayerListEntry>}
	 */
	private static function encodeEntries(array $entries) : array{
		return [isset($entries[0]) && $entries[0]->type === PlayerListPacket::TYPE_REMOVE ? self::REMOVAL : self::ADDITION, $entries];
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->signedIntBE($count);
	}

	private static function describeRemoval(PacketDescriber $d, ?PlayerListEntry $entry) : PlayerListEntry{
		return PlayerListEntry::createRemovalEntry($d->uuidBE($entry?->uuid));
	}

	private static function describeAddition(PacketDescriber $d, ?PlayerListEntry $entry) : PlayerListEntry{
		$uuid = $d->uuidBE($entry?->uuid);
		$actorUniqueId = $d->signedLongBE($entry?->actorUniqueId);
		$username = $d->string($entry?->username, self::describeLength(...));
		$skinId = $d->string($entry?->skinData->getSkinId(), self::describeLength(...));
		$skinData = $d->string($entry?->skinData->getSkinImage()->getFixedSizeData(), self::describeLength(...));
		return PlayerListEntry::createAdditionEntry($uuid, $actorUniqueId, $username, new SkinData($skinId, "", "", SkinImage::fromLegacy($skinData), fullSkinId: $skinId));
	}
}
