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
use pocketmine\network\mcpe\protocol\types\camera\CameraPreset;

/**
 * @phpstan-extends TypeLayout<CameraPreset>
 */
class CameraPresetLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraPreset{
		$name = $d->string($source->getName());
		$parent = $d->string($source->getParent());
		$xPosition = $d->optional($source->getXPosition(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$yPosition = $d->optional($source->getYPosition(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$zPosition = $d->optional($source->getZPosition(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$pitch = $d->optional($source->getPitch(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$yaw = $d->optional($source->getYaw(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));
		$audioListenerType = $d->optional($source->getAudioListenerType(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedByte($v));
		$playerEffects = $d->optional($source->getPlayerEffects(), static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));

		return new CameraPreset($name, $parent, $xPosition, $yPosition, $zPosition, $pitch, $yaw, null, null, null, null, null, null, null, null, null, null, null, $audioListenerType, $playerEffects, null, null, null, false, null);
	}

	protected function createBlank() : CameraPreset{
		return new CameraPreset('', '', null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, false, null);
	}
}
