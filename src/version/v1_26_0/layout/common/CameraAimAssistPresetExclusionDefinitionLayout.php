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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPresetExclusionDefinition;
use pocketmine\network\mcpe\protocol\version\v1_21_50\layout\common\CameraAimAssistPresetExclusionDefinitionLayout as Root;

#[OverridesLayout(Root::class)]
class CameraAimAssistPresetExclusionDefinitionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraAimAssistPresetExclusionDefinition{
		$blocks = $d->list($source->getBlocks(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$entities = $d->list($source->getEntities(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$blockTags = $d->list($source->getBlockTags(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$entityTypeFamilies = $d->list($source->getEntityTypeFamilies(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));

		return new CameraAimAssistPresetExclusionDefinition($blocks, $entities, $blockTags, $entityTypeFamilies);
	}
}
