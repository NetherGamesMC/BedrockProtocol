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

namespace pocketmine\network\mcpe\protocol\types\camera;

final class CameraAimAssistPreset{

	/**
	 * @param string[] $liquidTargetingList
	 * @phpstan-param list<string> $liquidTargetingList
	 * @param CameraAimAssistPresetItemSettings[] $itemSettings
	 * @phpstan-param list<CameraAimAssistPresetItemSettings> $itemSettings
	 */
	public function __construct(
		private string $identifier,
		private string $categories,
		private CameraAimAssistPresetExclusionDefinition $exclusionSettings,
		private array $liquidTargetingList,
		private array $itemSettings,
		private ?string $defaultItemSettings,
		private ?string $defaultHandSettings,
	){}

	public function getIdentifier() : string{ return $this->identifier; }

	public function getCategories() : string{ return $this->categories; }

	public function getExclusionSettings() : CameraAimAssistPresetExclusionDefinition{ return $this->exclusionSettings; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getLiquidTargetingList() : array{ return $this->liquidTargetingList; }

	/**
	 * @return CameraAimAssistPresetItemSettings[]
	 * @phpstan-return list<CameraAimAssistPresetItemSettings>
	 */
	public function getItemSettings() : array{ return $this->itemSettings; }

	public function getDefaultItemSettings() : ?string{ return $this->defaultItemSettings; }

	public function getDefaultHandSettings() : ?string{ return $this->defaultHandSettings; }
}
