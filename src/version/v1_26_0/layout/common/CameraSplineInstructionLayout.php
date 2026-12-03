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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraProgressOption;
use pocketmine\network\mcpe\protocol\types\camera\CameraRotationOption;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\types\camera\CameraSplineInstruction;
use pocketmine\network\mcpe\protocol\version\v1_21_120\layout\common\CameraSplineInstructionLayout as Root;

#[OverridesLayout(Root::class)]
class CameraSplineInstructionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraSplineInstruction{
		$totalTime = $d->floatLE($source->getTotalTime());
		$easeType = CameraSetInstructionEaseType::fromOrdinal($d->unsignedByte($source->getEaseType()->toOrdinal()));
		$curve = $d->list($source->getCurve(), static fn(PacketDescriber $d, ?Vector3 $point) : Vector3 => $d->vector3($point), null, PHP_INT_MAX, 12);
		$progressKeyFrames = $d->list($source->getProgressKeyFrames(), static fn(PacketDescriber $d, ?CameraProgressOption $option) : CameraProgressOption => $d->object($option, $d->getLayouts()->cameraProgressOption), null, PHP_INT_MAX, 8);
		$rotationOptions = $d->list($source->getRotationOptions(), static fn(PacketDescriber $d, ?CameraRotationOption $option) : CameraRotationOption => $d->object($option, $d->getLayouts()->cameraRotationOption), null, PHP_INT_MAX, 16);
		$splineIdentifier = $d->string($source->getSplineIdentifier());
		$loadFromJson = $d->bool($source->isLoadFromJson());

		return new CameraSplineInstruction($totalTime, $easeType, $curve, $progressKeyFrames, $rotationOptions, $splineIdentifier, $loadFromJson);
	}
}
