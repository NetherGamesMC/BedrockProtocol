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
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\SetScoreboardIdentityPacket;
use pocketmine\network\mcpe\protocol\types\ScoreboardIdentityPacketEntry;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\SetScoreboardIdentityLayout as Previous;

#[DescribesPacket(SetScoreboardIdentityPacket::class)]
class SetScoreboardIdentityLayout extends Previous{

	/**
	 * @return ScoreboardIdentityPacketEntry[]
	 * @phpstan-return list<ScoreboardIdentityPacketEntry>
	 */
	protected function describeEntries(PacketDescriber $d, SetScoreboardIdentityPacket $p) : array{
		return $d->list($p->entries, static function(PacketDescriber $d, ?ScoreboardIdentityPacketEntry $entry) : ScoreboardIdentityPacketEntry{
			$entry ??= new ScoreboardIdentityPacketEntry();
			$entry->scoreboardId = $d->signedVarLong($entry->scoreboardId ?? null);
			$entry->actorUniqueId = $d->optional($entry->actorUniqueId, static fn(PacketDescriber $d, ?int $id) : int => $d->actorUniqueId($id));
			return $entry;
		});
	}
}
