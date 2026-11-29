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
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistActorPriorityData;

/**
 * @phpstan-extends TypeLayout<CameraAimAssistActorPriorityData>
 */
class CameraAimAssistActorPriorityDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : CameraAimAssistActorPriorityData{
		return new CameraAimAssistActorPriorityData(
			$d->signedIntLE($source->getPresetIndex()),
			$d->signedIntLE($source->getCategoryIndex()),
			$d->signedIntLE($source->getActorIndex()),
			$d->signedIntLE($source->getPriority())
		);
	}

	protected function createBlank() : CameraAimAssistActorPriorityData{
		return new CameraAimAssistActorPriorityData(0, 0, 0, 0);
	}
}
