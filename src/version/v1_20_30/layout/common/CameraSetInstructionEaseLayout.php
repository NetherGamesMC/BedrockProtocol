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

namespace pocketmine\network\mcpe\protocol\version\v1_20_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEase;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;

/**
 * @phpstan-extends TypeLayout<CameraSetInstructionEase>
 */
class CameraSetInstructionEaseLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraSetInstructionEase{
		$type = CameraSetInstructionEaseType::fromOrdinal($d->unsignedByte($source->getType()->toOrdinal()));
		$duration = $d->floatLE($source->getDuration());

		return new CameraSetInstructionEase($type, $duration);
	}

	protected function createBlank() : CameraSetInstructionEase{
		return new CameraSetInstructionEase(CameraSetInstructionEaseType::LINEAR, 0.0);
	}
}
