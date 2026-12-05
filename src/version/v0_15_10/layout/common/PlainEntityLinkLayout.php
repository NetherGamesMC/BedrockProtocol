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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\entity\EntityLink;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\EntityLinkLayout;

/**
 * @phpstan-extends TypeLayout<EntityLink>
 */
#[OverridesLayout(EntityLinkLayout::class)]
final class PlainEntityLinkLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : EntityLink{
		return new EntityLink(
			$d->signedLongBE($source->fromActorUniqueId),
			$d->signedLongBE($source->toActorUniqueId),
			$d->unsignedByte($source->type),
			false,
			false,
			0.0
		);
	}

	protected function createBlank() : EntityLink{
		return new EntityLink(0, 0, 0, false, false, 0.0);
	}
}
