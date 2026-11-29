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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\PlayerListPacket;
use pocketmine\network\mcpe\protocol\types\PlayerListEntry;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<PlayerListEntry>
 */
class PlayerListEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PlayerListEntry{
		$entry = new PlayerListEntry();
		$entry->type = PlayerListPacket::TYPE_ADD;
		$entry->uuid = $d->uuid($source->uuid);
		$entry->actorUniqueId = $d->actorUniqueId($source->actorUniqueId);
		$entry->username = $d->string($source->username);
		$entry->xboxUserId = $d->string($source->xboxUserId);
		$entry->platformChatId = $d->string($source->platformChatId);
		$entry->buildPlatform = $d->signedIntLE($source->buildPlatform);
		$entry->skinData = $d->object($source->skinData, $d->getLayouts()->skinData);
		$entry->playFabId = $entry->skinData->getPlayFabId();
		$entry->isTeacher = $d->bool($source->isTeacher);
		$entry->isHost = $d->bool($source->isHost);

		return $entry;
	}

	protected function createBlank() : PlayerListEntry{
		$entry = new PlayerListEntry();
		$entry->uuid = Uuid::fromString(Uuid::NIL);
		$entry->actorUniqueId = 0;
		$entry->username = '';
		$entry->xboxUserId = '';
		$entry->skinData = new SkinData('', '', '', new SkinImage(0, 0, ''));
		return $entry;
	}
}
