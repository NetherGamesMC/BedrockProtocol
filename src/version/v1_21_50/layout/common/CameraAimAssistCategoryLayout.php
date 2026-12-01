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
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategory;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategoryPriorities;

/**
 * @phpstan-extends TypeLayout<CameraAimAssistCategory>
 */
class CameraAimAssistCategoryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraAimAssistCategory{
		$name = $d->string($source->getName());
		$priorities = $d->object($source->getPriorities(), $d->getLayouts()->cameraAimAssistCategoryPriorities);

		return new CameraAimAssistCategory($name, $priorities);
	}

	protected function createBlank() : CameraAimAssistCategory{
		return new CameraAimAssistCategory('', new CameraAimAssistCategoryPriorities([], [], [], [], null, null));
	}
}
