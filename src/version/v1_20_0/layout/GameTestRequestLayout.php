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
use pocketmine\network\mcpe\protocol\GameTestRequestPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<GameTestRequestPacket>
 */
#[DescribesPacket(GameTestRequestPacket::class, id: GameTestRequestPacket::NETWORK_ID)]
class GameTestRequestLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->maxTestsPerBatch = $d->signedVarInt($p->maxTestsPerBatch ?? null);
		$p->repeatCount = $d->signedVarInt($p->repeatCount ?? null);
		$p->rotation = $d->unsignedByte($p->rotation ?? null);
		$p->stopOnFailure = $d->bool($p->stopOnFailure ?? null);
		$p->testPosition = $d->blockPosition($p->testPosition ?? null);
		$p->testsPerRow = $d->signedVarInt($p->testsPerRow ?? null);
		$p->testName = $d->string($p->testName ?? null);
	}
}
