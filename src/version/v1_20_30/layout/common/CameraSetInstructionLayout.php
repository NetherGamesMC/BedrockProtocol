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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEase;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionRotation;

/**
 * @phpstan-extends TypeLayout<CameraSetInstruction>
 */
class CameraSetInstructionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraSetInstruction{
		$preset = $d->unsignedIntLE($source->getPreset());
		$ease = $d->optional($source->getEase(), static fn(PacketDescriber $d, ?CameraSetInstructionEase $v) : CameraSetInstructionEase => $d->object($v, $d->getLayouts()->cameraSetInstructionEase));
		$cameraPosition = $d->optional($source->getCameraPosition(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$rotation = $d->optional($source->getRotation(), static fn(PacketDescriber $d, ?CameraSetInstructionRotation $v) : CameraSetInstructionRotation => $d->object($v, $d->getLayouts()->cameraSetInstructionRotation));
		$facingPosition = $d->optional($source->getFacingPosition(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$default = $d->optional($source->getDefault(), static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));

		return new CameraSetInstruction($preset, $ease, $cameraPosition, $rotation, $facingPosition, null, null, $default, false);
	}

	protected function createBlank() : CameraSetInstruction{
		return new CameraSetInstruction(0, null, null, null, null, null, null, null, false);
	}
}
