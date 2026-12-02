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

namespace pocketmine\network\mcpe\protocol\version\v1_21_60\layout;

use pocketmine\network\mcpe\protocol\CommandBlockUpdatePacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<CommandBlockUpdatePacket>
 */
#[DescribesPacket(CommandBlockUpdatePacket::class)]
class CommandBlockUpdateLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->isBlock = $d->bool($p->isBlock ?? null);
		if($p->isBlock){
			$p->blockPosition = $d->blockPosition($p->blockPosition ?? null, false);
			$p->commandBlockMode = $d->unsignedVarInt($p->commandBlockMode ?? null);
			$p->isRedstoneMode = $d->bool($p->isRedstoneMode ?? null);
			$p->isConditional = $d->bool($p->isConditional ?? null);
		}else{
			$p->minecartActorRuntimeId = $d->actorRuntimeId($p->minecartActorRuntimeId ?? null);
		}
		$p->command = $d->string($p->command ?? null);
		$p->lastOutput = $d->string($p->lastOutput ?? null);
		$p->name = $d->string($p->name ?? null);
		$p->filteredName = $d->string($p->filteredName ?? null);
		$p->shouldTrackOutput = $d->bool($p->shouldTrackOutput ?? null);
		$p->tickDelay = $d->unsignedIntLE($p->tickDelay ?? null);
		$p->executeOnFirstTick = $d->bool($p->executeOnFirstTick ?? null);
	}
}
