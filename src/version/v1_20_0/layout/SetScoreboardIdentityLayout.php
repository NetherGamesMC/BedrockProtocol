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
use pocketmine\network\mcpe\protocol\SetScoreboardIdentityPacket;
use pocketmine\network\mcpe\protocol\types\ScoreboardIdentityPacketEntry;

/**
 * @phpstan-extends PacketLayout<SetScoreboardIdentityPacket>
 */
#[DescribesPacket(SetScoreboardIdentityPacket::class, id: SetScoreboardIdentityPacket::NETWORK_ID)]
class SetScoreboardIdentityLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->type = $d->unsignedByte($p->type ?? null);
		$p->entries = $this->describeEntries($d, $p);
	}

	/**
	 * @return ScoreboardIdentityPacketEntry[]
	 * @phpstan-return list<ScoreboardIdentityPacketEntry>
	 */
	protected function describeEntries(PacketDescriber $d, SetScoreboardIdentityPacket $p) : array{
		$register = $p->type === SetScoreboardIdentityPacket::TYPE_REGISTER_IDENTITY;
		return $d->list($p->entries, function(PacketDescriber $d, ?ScoreboardIdentityPacketEntry $entry) use ($register) : ScoreboardIdentityPacketEntry{
			$entry ??= new ScoreboardIdentityPacketEntry();
			$entry->scoreboardId = $d->signedVarLong($entry->scoreboardId ?? null);
			if($register){
				$entry->actorUniqueId = $d->actorUniqueId($entry->actorUniqueId);
			}
			return $entry;
		});
	}
}
