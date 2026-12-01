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
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPreset;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPresetExclusionDefinition;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPresetItemSettings;

/**
 * @phpstan-extends TypeLayout<CameraAimAssistPreset>
 */
class CameraAimAssistPresetLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraAimAssistPreset{
		$identifier = $d->string($source->getIdentifier());
		$categories = $d->string($source->getCategories());
		$exclusionSettings = $d->object($source->getExclusionSettings(), $d->getLayouts()->cameraAimAssistPresetExclusionDefinition);
		$liquidTargetingList = $d->list($source->getLiquidTargetingList(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$itemSettings = $d->list($source->getItemSettings(), static fn(PacketDescriber $d, ?CameraAimAssistPresetItemSettings $v) : CameraAimAssistPresetItemSettings => $d->object($v, $d->getLayouts()->cameraAimAssistPresetItemSettings));
		$defaultItemSettings = $d->optional($source->getDefaultItemSettings(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$defaultHandSettings = $d->optional($source->getDefaultHandSettings(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));

		return new CameraAimAssistPreset($identifier, $categories, $exclusionSettings, $liquidTargetingList, $itemSettings, $defaultItemSettings, $defaultHandSettings);
	}

	protected function createBlank() : CameraAimAssistPreset{
		return new CameraAimAssistPreset('', '', new CameraAimAssistPresetExclusionDefinition([], [], [], []), [], [], null, null);
	}
}
