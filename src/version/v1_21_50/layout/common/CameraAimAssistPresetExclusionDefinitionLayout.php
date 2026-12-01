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

namespace pocketmine\network\mcpe\protocol\version\v1_21_50\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPresetExclusionDefinition;

/**
 * @phpstan-extends TypeLayout<CameraAimAssistPresetExclusionDefinition>
 */
class CameraAimAssistPresetExclusionDefinitionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraAimAssistPresetExclusionDefinition{
		$blocks = $d->list($source->getBlocks(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));

		return new CameraAimAssistPresetExclusionDefinition($blocks, [], [], []);
	}

	protected function createBlank() : CameraAimAssistPresetExclusionDefinition{
		return new CameraAimAssistPresetExclusionDefinition([], [], [], []);
	}
}
