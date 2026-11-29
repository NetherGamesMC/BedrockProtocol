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
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstructionColor;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstructionTime;

/**
 * @phpstan-extends TypeLayout<CameraFadeInstruction>
 */
class CameraFadeInstructionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraFadeInstruction{
		$time = $d->optional($source->getTime(), static fn(PacketDescriber $d, ?CameraFadeInstructionTime $v) : CameraFadeInstructionTime => $d->object($v, $d->getLayouts()->cameraFadeInstructionTime));
		$color = $d->optional($source->getColor(), static fn(PacketDescriber $d, ?CameraFadeInstructionColor $v) : CameraFadeInstructionColor => $d->object($v, $d->getLayouts()->cameraFadeInstructionColor));

		return new CameraFadeInstruction($time, $color);
	}

	protected function createBlank() : CameraFadeInstruction{
		return new CameraFadeInstruction(null, null);
	}
}
