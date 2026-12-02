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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPreset;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPresetItemSettings;
use pocketmine\network\mcpe\protocol\version\v1_21_50\layout\common\CameraAimAssistPresetLayout as Root;

#[OverridesLayout(Root::class)]
class CameraAimAssistPresetLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraAimAssistPreset{
		$identifier = $d->string($source->getIdentifier());
		$exclusionSettings = $d->object($source->getExclusionSettings(), $d->getLayouts()->cameraAimAssistPresetExclusionDefinition);
		$liquidTargetingList = $d->list($source->getLiquidTargetingList(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$itemSettings = $d->list($source->getItemSettings(), static fn(PacketDescriber $d, ?CameraAimAssistPresetItemSettings $v) : CameraAimAssistPresetItemSettings => $d->object($v, $d->getLayouts()->cameraAimAssistPresetItemSettings));
		$defaultItemSettings = $d->optional($source->getDefaultItemSettings(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$defaultHandSettings = $d->optional($source->getDefaultHandSettings(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));

		return new CameraAimAssistPreset($identifier, '', $exclusionSettings, $liquidTargetingList, $itemSettings, $defaultItemSettings, $defaultHandSettings);
	}
}
