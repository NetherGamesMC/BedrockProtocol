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

namespace pocketmine\network\mcpe\protocol\version\v1_21_20\layout\common;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraTargetInstruction;

/**
 * @phpstan-extends TypeLayout<CameraTargetInstruction>
 */
class CameraTargetInstructionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraTargetInstruction{
		$targetCenterOffset = $d->optional($source->getTargetCenterOffset(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$actorUniqueId = $d->signedLongLE($source->getActorUniqueId());

		return new CameraTargetInstruction($targetCenterOffset, $actorUniqueId);
	}

	protected function createBlank() : CameraTargetInstruction{
		return new CameraTargetInstruction(null, 0);
	}
}
