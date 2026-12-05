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
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\GameMode;
use pocketmine\network\mcpe\protocol\types\LevelSettings;
use pocketmine\network\mcpe\protocol\types\SpawnSettings;

/**
 * @phpstan-extends PacketLayout<StartGamePacket>
 */
#[DescribesPacket(StartGamePacket::class, id: 0x09)]
final class StartGameLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->levelSettings = $this->describeWorld($d, $p);
		$p->levelId = $d->string($p->levelId, self::describeLength(...));
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	private function describeWorld(PacketDescriber $d, StartGamePacket $p) : LevelSettings{
		$settings = $p->levelSettings ?? new LevelSettings();
		$settings->seed = $d->unsignedIntBE($settings->seed ?? null);
		$dimension = $d->unsignedByte(isset($settings->spawnSettings) ? $settings->spawnSettings->getDimension() : null);
		$settings->spawnSettings = new SpawnSettings(0, "", $dimension);
		$settings->generator = $d->signedIntBE($settings->generator);
		$p->playerGamemode = GameMode::fromPacket($d->signedIntBE(($p->playerGamemode ?? null)?->value));
		$settings->worldGamemode = $p->playerGamemode;
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$settings->spawnPosition = $d->blockPositionBE($settings->spawnPosition ?? null);
		$p->playerPosition = $d->vector3BE($p->playerPosition ?? null);
		$settings->hasBeenLoadedInCreative = $d->bool($settings->hasBeenLoadedInCreative);
		$settings->isDayCycleStopped = $d->bool($settings->isDayCycleStopped);
		$settings->hasEduFeaturesEnabled = $d->bool($settings->hasEduFeaturesEnabled);
		$settings->rainLevel = $d->floatBE($settings->rainLevel ?? null);
		$settings->lightningLevel = $d->floatBE($settings->lightningLevel ?? null);
		return $settings;
	}
}
