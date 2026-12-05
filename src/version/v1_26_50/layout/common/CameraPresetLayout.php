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

use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraPreset;
use pocketmine\network\mcpe\protocol\types\camera\CameraPresetAimAssist;
use pocketmine\network\mcpe\protocol\types\ControlScheme;
use pocketmine\network\mcpe\protocol\version\v1_20_30\layout\common\CameraPresetLayout as Root;

#[OverridesLayout(Root::class)]
class CameraPresetLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraPreset{
		$name = $d->string($source->getName());
		$parent = $d->string($source->getParent());
		$xPosition = $d->optional($source->getXPosition(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$yPosition = $d->optional($source->getYPosition(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$zPosition = $d->optional($source->getZPosition(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$pitch = $d->optional($source->getPitch(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$yaw = $d->optional($source->getYaw(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$rotationSpeed = $d->optional($source->getRotationSpeed(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$snapToTarget = $d->optional($source->getSnapToTarget(), static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
		$horizontalRotationLimit = $d->optional($source->getHorizontalRotationLimit(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$verticalRotationLimit = $d->optional($source->getVerticalRotationLimit(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$continueTargeting = $d->optional($source->getContinueTargeting(), static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
		$blockListeningRadius = $d->optional($source->getBlockListeningRadius(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$viewOffset = $d->optional($source->getViewOffset(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$entityOffset = $d->optional($source->getEntityOffset(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$radius = $d->optional($source->getRadius(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$yawLimitMin = $d->optional($source->getYawLimitMin(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$yawLimitMax = $d->optional($source->getYawLimitMax(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$audioListenerType = $d->optional($source->getAudioListenerType(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedByte($v));
		$playerEffects = $d->optional($source->getPlayerEffects(), static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
		$aimAssist = $d->optional($source->getAimAssist(), static fn(PacketDescriber $d, ?CameraPresetAimAssist $v) : CameraPresetAimAssist => $d->object($v, $d->getLayouts()->cameraPresetAimAssist));
		$controlScheme = $d->optional($source->getControlScheme(), static fn(PacketDescriber $d, ?ControlScheme $v) : ControlScheme => ControlScheme::fromPacket($d->unsignedByte($v?->value)));
		$applyInheritedStartingRotation = $d->bool($source->isApplyInheritedStartingRotation());
		$startingRotation = $d->optional($source->getStartingRotation(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));

		return new CameraPreset($name, $parent, $xPosition, $yPosition, $zPosition, $pitch, $yaw, $rotationSpeed, $snapToTarget, $horizontalRotationLimit, $verticalRotationLimit, $continueTargeting, $blockListeningRadius, $viewOffset, $entityOffset, $radius, $yawLimitMin, $yawLimitMax, $audioListenerType, $playerEffects, null, $aimAssist, $controlScheme, $applyInheritedStartingRotation, $startingRotation);
	}
}
