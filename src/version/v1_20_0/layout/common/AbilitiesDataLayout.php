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
use pocketmine\network\mcpe\protocol\types\AbilitiesData;
use pocketmine\network\mcpe\protocol\types\AbilitiesLayer;
use pocketmine\network\mcpe\protocol\types\command\CommandPermissions;
use pocketmine\network\mcpe\protocol\types\PlayerPermissions;

/**
 * @phpstan-extends TypeLayout<AbilitiesData>
 */
class AbilitiesDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : AbilitiesData{
		$targetActorUniqueId = $d->signedLongLE($source->getTargetActorUniqueId());
		$playerPermission = PlayerPermissions::fromPacket($d->unsignedByte($source->getPlayerPermission()->value));
		$commandPermission = CommandPermissions::fromOrdinal($d->unsignedByte($source->getCommandPermission()->toOrdinal()));
		$layers = $d->list(
			$source->getAbilityLayers(),
			static fn(PacketDescriber $d, ?AbilitiesLayer $layer) : AbilitiesLayer => $d->object($layer, $d->getLayouts()->abilitiesLayer),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedByte($count),
			255,
			18
		);

		return new AbilitiesData($commandPermission, $playerPermission, $targetActorUniqueId, $layers);
	}

	protected function createBlank() : AbilitiesData{
		return new AbilitiesData(CommandPermissions::NORMAL, PlayerPermissions::VISITOR, 0, []);
	}
}
