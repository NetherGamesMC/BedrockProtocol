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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\TextPacket;
use pocketmine\network\mcpe\protocol\version\v1_21_130\layout\TextLayout as Previous;

#[DescribesPacket(TextPacket::class)]
class TextLayout extends Previous{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->needsTranslation = $d->bool($p->needsTranslation);
		$category = $d->unsignedByte(self::categoryOf($p->type ?? null));
		$p->type = $d->unsignedByte($p->type ?? null);
		$this->describeContent($d, $p, $category);
		$p->xboxUserId = $d->string($p->xboxUserId);
		$p->platformChatId = $d->string($p->platformChatId);
		$p->filteredMessage = $d->optional($p->filteredMessage, static fn(PacketDescriber $d, ?string $message) : string => $d->string($message));
	}
}
