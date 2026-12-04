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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerListPacket;
use pocketmine\network\mcpe\protocol\types\PlayerListEntry;

/**
 * @phpstan-extends PacketLayout<PlayerListPacket>
 */
#[DescribesPacket(PlayerListPacket::class)]
class PlayerListLayout extends PacketLayout{
	private const TYPE_REMOVE = 0;
	private const TYPE_ADD = 1;
	private const INNER_TYPES = [
		self::TYPE_ADD => 0,
		self::TYPE_REMOVE => 1,
	];

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->entries = $d->list(
			$p->entries,
			static fn(PacketDescriber $d, ?PlayerListEntry $entry) : PlayerListEntry => self::describeEntry($d, $entry),
			null,
			PHP_INT_MAX,
			17
		);
	}

	private static function describeEntry(PacketDescriber $d, ?PlayerListEntry $entry) : PlayerListEntry{
		$type = $d->unsignedVarInt($entry?->type);
		$expectedInnerType = self::INNER_TYPES[$type] ?? throw new InvalidPacketDataException("Unknown player list entry type $type");
		$innerType = $d->unsignedByte($expectedInnerType);
		if($innerType !== $expectedInnerType){
			throw new InvalidPacketDataException("Unexpected inner type $innerType for player list entry type $type, expected $expectedInnerType");
		}
		return $type === self::TYPE_REMOVE ?
			PlayerListEntry::createRemovalEntry($d->uuid($entry?->uuid)) :
			$d->object($entry, $d->getLayouts()->playerListEntry);
	}
}
