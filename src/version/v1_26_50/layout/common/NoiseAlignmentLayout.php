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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\NoiseAlignment;
use pocketmine\network\mcpe\protocol\types\NoiseAlignmentType;

/**
 * @phpstan-extends TypeLayout<NoiseAlignment>
 */
class NoiseAlignmentLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : NoiseAlignment{
		$type = NoiseAlignmentType::fromPacket($d->unsignedByte($source->getType()->value));
		$value = $d->unsignedVarInt($source->getValue());

		return new NoiseAlignment($type, $value);
	}

	protected function createBlank() : NoiseAlignment{
		return new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, 0);
	}
}
