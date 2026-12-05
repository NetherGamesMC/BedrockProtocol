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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\PlayerListPacket;
use pocketmine\network\mcpe\protocol\types\PlayerListEntry;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\PlayerListEntryLayout as Root;

#[OverridesLayout(Root::class)]
class PlayerListEntryLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : PlayerListEntry{
		$entry = new PlayerListEntry();
		$entry->type = PlayerListPacket::TYPE_ADD;
		$entry->uuid = $d->uuid($source->uuid);
		$entry->actorUniqueId = $d->actorUniqueId($source->actorUniqueId);
		$entry->username = $d->string($source->username);
		$entry->xboxUserId = $d->string($source->xboxUserId);
		$entry->playFabId = $d->string($source->playFabId !== '' ? $source->playFabId : $source->skinData->getPlayFabId());
		$entry->platformChatId = $d->string($source->platformChatId);
		$entry->buildPlatform = $d->signedIntLE($source->buildPlatform);
		$entry->skinData = $d->object($source->skinData, $d->getLayouts()->skinData);
		$entry->isTeacher = $d->bool($source->isTeacher);
		$entry->isHost = $d->bool($source->isHost);
		$entry->isSubClient = $d->bool($source->isSubClient);
		$entry->color = $d->color($source->color ?? new Color(255, 255, 255));

		return $entry;
	}
}
