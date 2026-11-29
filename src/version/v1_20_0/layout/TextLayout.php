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
use pocketmine\network\mcpe\protocol\TextPacket;

/**
 * @phpstan-extends PacketLayout<TextPacket>
 */
#[DescribesPacket(TextPacket::class, id: TextPacket::NETWORK_ID)]
class TextLayout extends PacketLayout{
	protected const CATEGORY_MESSAGE_ONLY = 0;
	protected const CATEGORY_AUTHORED_MESSAGE = 1;
	protected const CATEGORY_MESSAGE_WITH_PARAMETERS = 2;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->type = $d->unsignedByte($p->type ?? null);
		$p->needsTranslation = $d->bool($p->needsTranslation);
		$this->describeContent($d, $p, null);
		$p->xboxUserId = $d->string($p->xboxUserId);
		$p->platformChatId = $d->string($p->platformChatId);
	}

	protected function describeContent(PacketDescriber $d, TextPacket $p, ?int $category) : void{
		$expectedCategory = self::categoryOf($p->type);
		if($category !== null && $expectedCategory !== null && $category !== $expectedCategory){
			throw new InvalidPacketDataException("Decoded TextPacket has invalid structure: type $p->type requires category $expectedCategory");
		}
		switch($expectedCategory){
			case self::CATEGORY_AUTHORED_MESSAGE:
				$p->sourceName = $d->string($p->sourceName ?? null);
				$p->message = $d->string($p->message ?? null);
				break;
			case self::CATEGORY_MESSAGE_ONLY:
				$p->message = $d->string($p->message ?? null);
				break;
			case self::CATEGORY_MESSAGE_WITH_PARAMETERS:
				$p->message = $d->string($p->message ?? null);
				$p->parameters = $d->list($p->parameters, static fn(PacketDescriber $d, ?string $parameter) : string => $d->string($parameter));
				break;
		}
	}

	protected static function categoryOf(?int $type) : ?int{
		return match($type){
			TextPacket::TYPE_RAW,
			TextPacket::TYPE_TIP,
			TextPacket::TYPE_SYSTEM,
			TextPacket::TYPE_JSON_WHISPER,
			TextPacket::TYPE_JSON_ANNOUNCEMENT,
			TextPacket::TYPE_JSON => self::CATEGORY_MESSAGE_ONLY,
			TextPacket::TYPE_CHAT,
			TextPacket::TYPE_WHISPER,
			TextPacket::TYPE_ANNOUNCEMENT => self::CATEGORY_AUTHORED_MESSAGE,
			TextPacket::TYPE_TRANSLATION,
			TextPacket::TYPE_POPUP,
			TextPacket::TYPE_JUKEBOX_POPUP => self::CATEGORY_MESSAGE_WITH_PARAMETERS,
			default => null,
		};
	}
}
