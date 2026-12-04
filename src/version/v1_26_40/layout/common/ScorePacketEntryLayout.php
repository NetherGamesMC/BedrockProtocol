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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntryAction;

/**
 * @phpstan-extends TypeLayout<ScorePacketEntry>
 */
class ScorePacketEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : ScorePacketEntry{
		$entry = new ScorePacketEntry();
		$entry->action = ScorePacketEntryAction::fromOrdinal($d->unsignedVarInt($source->action->toOrdinal()));
		$innerType = $d->string($entry->action->value);
		if($innerType !== $entry->action->value){
			throw new InvalidPacketDataException("Expected inner type {$entry->action->value} for score packet entry ordinal {$entry->action->toOrdinal()}, got $innerType");
		}
		$entry->scoreboardId = $d->signedVarLong($source->scoreboardId);
		if($entry->action === ScorePacketEntryAction::REMOVE){
			$entry->objectiveName = $this->describeRemovedObjective($d, $source->objectiveName);
		}elseif($entry->action === ScorePacketEntryAction::CHANGE_PLAYER || $entry->action === ScorePacketEntryAction::CHANGE_ENTITY){
			$entry->objectiveName = $d->string($source->objectiveName);
			$entry->score = $d->signedIntLE($source->score);
			$entry->actorUniqueId = $d->actorUniqueId($source->actorUniqueId);
		}else{
			$entry->objectiveName = $d->string($source->objectiveName);
			$entry->score = $d->signedIntLE($source->score);
			$entry->customName = $d->string($source->customName);
		}

		return $entry;
	}

	protected function describeRemovedObjective(PacketDescriber $d, ?string $objectiveName) : ?string{
		return $d->optional($objectiveName, static fn(PacketDescriber $d, ?string $name) : string => $d->string($name));
	}

	protected function createBlank() : ScorePacketEntry{
		$entry = new ScorePacketEntry();
		$entry->action = ScorePacketEntryAction::CHANGE_PLAYER;
		$entry->scoreboardId = 0;
		$entry->objectiveName = null;
		return $entry;
	}
}
