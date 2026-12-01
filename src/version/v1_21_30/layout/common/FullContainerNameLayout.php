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

namespace pocketmine\network\mcpe\protocol\version\v1_21_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\FullContainerName;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\FullContainerNameLayout as Root;

/**
 * @phpstan-extends TypeLayout<FullContainerName>
 */
#[OverridesLayout(Root::class)]
class FullContainerNameLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : FullContainerName{
		return new FullContainerName(
			$d->unsignedByte($source->getContainerId()),
			$d->optional($source->getDynamicId(), static fn(PacketDescriber $d, ?int $id) : int => $d->unsignedIntLE($id))
		);
	}

	protected function createBlank() : FullContainerName{
		return new FullContainerName(0);
	}
}
