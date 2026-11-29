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
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntryAction;

/**
 * @phpstan-extends PacketLayout<SetScorePacket>
 */
#[DescribesPacket(SetScorePacket::class, id: SetScorePacket::NETWORK_ID)]
class SetScoreLayout extends PacketLayout{
	/**
	 * @param ScorePacketEntry[]|null $entries
	 * @phpstan-param list<ScorePacketEntry>|null $entries
	 */
	private static function typeOf(?array $entries) : ?int{
		if($entries === null){
			return null;
		}
		$isRemove = null;
		foreach($entries as $entry){
			$entryIsRemove = $entry->action === ScorePacketEntryAction::REMOVE;
			if($isRemove === null){
				$isRemove = $entryIsRemove;
			}elseif($isRemove !== $entryIsRemove){
				throw new \InvalidArgumentException("Protocols older than 1.26.40 cannot mix REMOVE and CHANGE entries in a single SetScorePacket");
			}
		}
		return $isRemove === true ? SetScorePacket::TYPE_REMOVE : SetScorePacket::TYPE_CHANGE;
	}

	private static function actionFromLegacyEntryType(int $type) : ScorePacketEntryAction{
		return match($type){
			ScorePacketEntry::TYPE_PLAYER => ScorePacketEntryAction::CHANGE_PLAYER,
			ScorePacketEntry::TYPE_ENTITY => ScorePacketEntryAction::CHANGE_ENTITY,
			ScorePacketEntry::TYPE_FAKE_PLAYER => ScorePacketEntryAction::CHANGE_FAKE_PLAYER,
			default => throw new InvalidPacketDataException("Unknown entry type $type"),
		};
	}

	private static function actionToLegacyEntryType(ScorePacketEntryAction $action) : int{
		return match($action){
			ScorePacketEntryAction::CHANGE_PLAYER => ScorePacketEntry::TYPE_PLAYER,
			ScorePacketEntryAction::CHANGE_ENTITY => ScorePacketEntry::TYPE_ENTITY,
			ScorePacketEntryAction::CHANGE_FAKE_PLAYER => ScorePacketEntry::TYPE_FAKE_PLAYER,
			ScorePacketEntryAction::REMOVE => throw new \InvalidArgumentException("REMOVE has no legacy entry type"),
		};
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$type = $d->unsignedByte(self::typeOf($p->entries ?? null));
		$p->entries = $d->list($p->entries, fn(PacketDescriber $d, ?ScorePacketEntry $entry) : ScorePacketEntry => $this->describeEntry($d, $entry, $type === SetScorePacket::TYPE_REMOVE));
	}

	private function describeEntry(PacketDescriber $d, ?ScorePacketEntry $source, bool $isRemove) : ScorePacketEntry{
		$entry = new ScorePacketEntry();
		$entry->scoreboardId = $d->signedVarLong($source?->scoreboardId);
		$entry->objectiveName = $d->string($isRemove ? ($source->objectiveName ?? "") : $source?->objectiveName);
		$entry->score = $d->signedIntLE($source?->score);
		if($isRemove){
			$entry->action = ScorePacketEntryAction::REMOVE;
		}else{
			$entry->action = $d->mapped(
				$source?->action,
				static fn(PacketDescriber $d, ?int $type) : int => $d->unsignedByte($type),
				self::actionFromLegacyEntryType(...),
				self::actionToLegacyEntryType(...)
			);
			if($entry->action === ScorePacketEntryAction::CHANGE_FAKE_PLAYER){
				$entry->customName = $d->string($source?->customName);
			}else{
				$entry->actorUniqueId = $d->actorUniqueId($source?->actorUniqueId);
			}
		}
		return $entry;
	}
}
