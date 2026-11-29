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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntryAction;

#[DescribedFields]
class SetScorePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SET_SCORE_PACKET;

	/*
	 * Legacy (<= 1.26.30) packet-level type. Since 1.26.40 every entry carries its own ScorePacketEntryAction; for
	 * older protocols the packet type is derived from the entries' actions (which therefore must not mix REMOVE with
	 * CHANGE_* actions).
	 */
	/** @deprecated use ScorePacketEntryAction on each entry */
	public const TYPE_CHANGE = 0;
	/** @deprecated use ScorePacketEntryAction::REMOVE on each entry */
	public const TYPE_REMOVE = 1;

	/**
	 * @var ScorePacketEntry[]
	 * @phpstan-var list<ScorePacketEntry>
	 */
	public array $entries = [];

	/**
	 * @generate-create-func
	 * @param ScorePacketEntry[] $entries
	 * @phpstan-param list<ScorePacketEntry> $entries
	 */
	public static function create(array $entries) : self{
		$result = new self;
		$result->entries = $entries;
		return $result;
	}

	/**
	 * @return ScorePacketEntry[]
	 * @phpstan-return list<ScorePacketEntry>
	 */
	public function getEntries() : array{ return $this->entries; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleSetScore($this);
	}
}
