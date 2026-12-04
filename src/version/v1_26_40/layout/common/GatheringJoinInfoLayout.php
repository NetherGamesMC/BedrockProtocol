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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\GatheringJoinInfo;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\GatheringJoinInfoLayout as Root;
use Ramsey\Uuid\UuidInterface;

#[OverridesLayout(Root::class)]
class GatheringJoinInfoLayout extends Root{
	private static function describeId(PacketDescriber $d, ?UuidInterface $id) : UuidInterface{
		return $d->uuid($id);
	}

	private static function describeName(PacketDescriber $d, ?string $name) : string{
		return $d->string($name);
	}

	public function describe(PacketDescriber $d, object $source) : GatheringJoinInfo{
		return new GatheringJoinInfo(
			$d->uuid($source->getExperienceId()),
			$d->string($source->getExperienceName()),
			$d->optional($source->getExperienceWorldId(), self::describeId(...)),
			$d->optional($source->getExperienceWorldName(), self::describeName(...)),
			$d->string($source->getCreatorId()),
			$d->optional($source->getTargetId(), self::describeId(...)),
			$d->optional($source->getScenarioId(), self::describeName(...)),
			$d->optional($source->getServerId(), self::describeName(...))
		);
	}
}
