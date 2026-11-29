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
use pocketmine\network\mcpe\protocol\types\GatheringJoinInfo;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<GatheringJoinInfo>
 */
class GatheringJoinInfoLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : GatheringJoinInfo{
		return new GatheringJoinInfo(
			$d->uuid($source->getExperienceId()),
			$d->string($source->getExperienceName()),
			$d->uuid($source->getExperienceWorldId() ?? Uuid::fromString(Uuid::NIL)),
			$d->string($source->getExperienceWorldName() ?? ''),
			$d->string($source->getCreatorId()),
			null,
			null,
			null
		);
	}

	protected function createBlank() : GatheringJoinInfo{
		return new GatheringJoinInfo(Uuid::fromString(Uuid::NIL), '', null, null, '', null, null, null);
	}
}
