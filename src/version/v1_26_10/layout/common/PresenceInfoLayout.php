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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\PresenceInfo;

/**
 * @phpstan-extends TypeLayout<PresenceInfo>
 */
class PresenceInfoLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PresenceInfo{
		$experienceName = $d->string($source->getExperienceName() ?? throw new \InvalidArgumentException("experienceName must be set"));
		$worldName = $d->string($source->getWorldName() ?? throw new \InvalidArgumentException("worldName must be set"));

		return new PresenceInfo(null, $experienceName, $worldName);
	}

	protected function createBlank() : PresenceInfo{
		return new PresenceInfo(null, '', '');
	}
}
