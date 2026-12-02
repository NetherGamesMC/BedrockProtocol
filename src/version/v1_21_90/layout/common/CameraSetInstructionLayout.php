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

namespace pocketmine\network\mcpe\protocol\version\v1_21_90\layout\common;

use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEase;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionRotation;
use pocketmine\network\mcpe\protocol\version\v1_20_30\layout\common\CameraSetInstructionLayout as Root;

#[OverridesLayout(Root::class)]
class CameraSetInstructionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraSetInstruction{
		$preset = $d->unsignedIntLE($source->getPreset());
		$ease = $d->optional($source->getEase(), static fn(PacketDescriber $d, ?CameraSetInstructionEase $v) : CameraSetInstructionEase => $d->object($v, $d->getLayouts()->cameraSetInstructionEase));
		$cameraPosition = $d->optional($source->getCameraPosition(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$rotation = $d->optional($source->getRotation(), static fn(PacketDescriber $d, ?CameraSetInstructionRotation $v) : CameraSetInstructionRotation => $d->object($v, $d->getLayouts()->cameraSetInstructionRotation));
		$facingPosition = $d->optional($source->getFacingPosition(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$viewOffset = $d->optional($source->getViewOffset(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$entityOffset = $d->optional($source->getEntityOffset(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$default = $d->optional($source->getDefault(), static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
		$ignoreStartingValuesComponent = $d->bool($source->isIgnoringStartingValuesComponent());

		return new CameraSetInstruction($preset, $ease, $cameraPosition, $rotation, $facingPosition, $viewOffset, $entityOffset, $default, $ignoreStartingValuesComponent);
	}
}
