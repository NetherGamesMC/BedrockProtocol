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

namespace pocketmine\network\mcpe\protocol\version\v1_21_60\layout\common;

use pocketmine\math\Vector2;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistTargetMode;
use pocketmine\network\mcpe\protocol\types\camera\CameraPresetAimAssist;

/**
 * @phpstan-extends TypeLayout<CameraPresetAimAssist>
 */
class CameraPresetAimAssistLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraPresetAimAssist{
		$presetId = $d->optional($source->getPresetId(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$targetMode = $d->optional($source->getTargetMode(), static fn(PacketDescriber $d, ?CameraAimAssistTargetMode $v) : CameraAimAssistTargetMode => CameraAimAssistTargetMode::fromPacket($d->unsignedByte($v?->value)));
		$viewAngle = $d->optional($source->getViewAngle(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$distance = $d->optional($source->getDistance(), static fn(PacketDescriber $d, ?float $v) : float => $d->floatLE($v));

		return new CameraPresetAimAssist($presetId, $targetMode, $viewAngle, $distance);
	}

	protected function createBlank() : CameraPresetAimAssist{
		return new CameraPresetAimAssist(null, null, null, null);
	}
}
