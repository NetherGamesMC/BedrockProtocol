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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentTransitionSettings;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;

/**
 * @phpstan-extends TypeLayout<AttributeEnvironmentTransitionSettings>
 */
class AttributeEnvironmentTransitionSettingsLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeEnvironmentTransitionSettings{
		$totalTransitionTicks = $d->unsignedVarInt($source->getTotalTransitionTicks());
		$currentTransitionTicks = $d->unsignedVarInt($source->getCurrentTransitionTicks());
		$easeType = CameraSetInstructionEaseType::fromOrdinal($d->signedVarInt($source->getEaseType()->toOrdinal()));
		$clockName = $d->string($source->getClockName());

		return new AttributeEnvironmentTransitionSettings($totalTransitionTicks, $currentTransitionTicks, $easeType, $clockName);
	}

	protected function createBlank() : AttributeEnvironmentTransitionSettings{
		return new AttributeEnvironmentTransitionSettings(0, 0, CameraSetInstructionEaseType::LINEAR, '');
	}
}
