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

namespace pocketmine\network\mcpe\protocol\types;

use pocketmine\network\mcpe\protocol\types\command\CommandPermissions;

final class AbilitiesData{
	/**
	 * @param AbilitiesLayer[] $abilityLayers
	 * @phpstan-param list<AbilitiesLayer> $abilityLayers
	 */
	public function __construct(
		private CommandPermissions $commandPermission,
		private PlayerPermissions $playerPermission,
		private int $targetActorUniqueId, //This is a little-endian long, NOT a var-long. (WTF Mojang)
		private array $abilityLayers
	){}

	public function getCommandPermission() : CommandPermissions{ return $this->commandPermission; }

	public function getPlayerPermission() : PlayerPermissions{ return $this->playerPermission; }

	public function getTargetActorUniqueId() : int{ return $this->targetActorUniqueId; }

	/**
	 * @return AbilitiesLayer[]
	 * @phpstan-return list<AbilitiesLayer>
	 */
	public function getAbilityLayers() : array{ return $this->abilityLayers; }
}
