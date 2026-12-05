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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\SetPlayerGameTypePacket;
use pocketmine\network\mcpe\protocol\types\GameMode;

/**
 * @phpstan-extends PacketLayout<SetPlayerGameTypePacket>
 */
#[DescribesPacket(SetPlayerGameTypePacket::class, id: 0x37)]
final class SetPlayerGameTypeLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->gamemode = $d->mapped($p->gamemode ?? null, self::describeGameMode(...), self::decodeGameMode(...), self::encodeGameMode(...));
	}

	private static function describeGameMode(PacketDescriber $d, ?int $gameMode) : int{
		return $d->signedIntBE($gameMode);
	}

	private static function decodeGameMode(int $gameMode) : GameMode{
		return GameMode::fromPacket($gameMode);
	}

	private static function encodeGameMode(GameMode $gameMode) : int{
		return $gameMode === GameMode::CREATIVE || $gameMode === GameMode::CREATIVE_VIEWER ? 1 : 0;
	}
}
