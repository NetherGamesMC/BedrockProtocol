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

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\GameMode;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;

/**
 * @phpstan-extends PacketLayout<StartGamePacket>
 */
#[DescribesPacket(StartGamePacket::class, id: StartGamePacket::NETWORK_ID)]
class StartGameLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorUniqueId = $d->actorUniqueId($p->actorUniqueId ?? null);
		$p->actorRuntimeId = $d->actorRuntimeId($p->actorRuntimeId ?? null);
		$p->playerGamemode = GameMode::fromPacket($d->signedVarInt(($p->playerGamemode ?? null)?->value));
		$p->playerPosition = $d->vector3($p->playerPosition ?? null);
		$p->pitch = $d->floatLE($p->pitch ?? null);
		$p->yaw = $d->floatLE($p->yaw ?? null);
		$p->levelSettings = $d->object($p->levelSettings ?? null, $d->getLayouts()->levelSettings);
		$this->describeLevelTelemetry($d, $p);
		$p->levelId = $d->string($p->levelId);
		$p->worldName = $d->string($p->worldName ?? null);
		$p->premiumWorldTemplateId = $d->string($p->premiumWorldTemplateId);
		$p->isTrial = $d->bool($p->isTrial);
		$p->playerMovementSettings = $d->object($p->playerMovementSettings ?? null, $d->getLayouts()->playerMovementSettings);
		$p->currentTick = $d->unsignedLongLE($p->currentTick);
		$p->enchantmentSeed = $d->signedVarInt($p->enchantmentSeed);
		$p->blockPalette = $d->list($p->blockPalette, static fn(PacketDescriber $d, ?BlockPaletteEntry $entry) : BlockPaletteEntry => $d->object($entry, $d->getLayouts()->blockPaletteEntry));
		$this->describeItemTable($d, $p);
		$p->multiplayerCorrelationId = $d->string($p->multiplayerCorrelationId);
		$p->enableNewInventorySystem = $d->bool($p->enableNewInventorySystem);
		$p->serverSoftwareVersion = $d->string($p->serverSoftwareVersion ?? null);
		$p->playerActorProperties = $d->compoundNbt($p->playerActorProperties ?? null);
		$p->blockPaletteChecksum = $d->unsignedLongLE($p->blockPaletteChecksum ?? null);
		$p->worldTemplateId = $d->uuid($p->worldTemplateId ?? null);
		$p->enableClientSideChunkGeneration = $d->bool($p->enableClientSideChunkGeneration ?? null);
		$p->blockNetworkIdsAreHashes = $d->bool($p->blockNetworkIdsAreHashes);
		$this->describeTickDeath($d, $p);
		$p->networkPermissions = $d->object($p->networkPermissions ?? null, $d->getLayouts()->networkPermissions);
		$this->describeServerInfo($d, $p);
	}

	protected function describeLevelTelemetry(PacketDescriber $d, StartGamePacket $p) : void{
	}

	protected function describeItemTable(PacketDescriber $d, StartGamePacket $p) : void{
		$p->itemTable = $d->list($p->itemTable ?? null, static function(PacketDescriber $d, ?ItemTypeEntry $entry) : ItemTypeEntry{
			$stringId = $d->string($entry?->getStringId());
			$numericId = $d->signedShortLE($entry?->getNumericId());
			$isComponentBased = $d->bool($entry?->isComponentBased());

			return new ItemTypeEntry($stringId, $numericId, $isComponentBased, -1, new CacheableNbt(new CompoundTag()));
		});
	}

	protected function describeTickDeath(PacketDescriber $d, StartGamePacket $p) : void{
	}

	protected function describeServerInfo(PacketDescriber $d, StartGamePacket $p) : void{
	}
}
