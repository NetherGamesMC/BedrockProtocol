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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\PresenceInfo;
use pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common\PresenceInfoLayout as Root;

#[OverridesLayout(Root::class)]
class PresenceInfoLayout extends Root{
	private static function describeName(PacketDescriber $d, ?string $name) : string{
		return $d->string($name);
	}

	public function describe(PacketDescriber $d, object $source) : PresenceInfo{
		$experienceName = $d->optional($source->getExperienceName(), self::describeName(...));
		$worldName = $d->optional($source->getWorldName(), self::describeName(...));
		$richPresenceId = $d->string($source->getRichPresenceId() ?? "");

		return new PresenceInfo($richPresenceId, $experienceName, $worldName);
	}
}
