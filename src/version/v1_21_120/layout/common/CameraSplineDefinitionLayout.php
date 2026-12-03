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

namespace pocketmine\network\mcpe\protocol\version\v1_21_120\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\types\camera\CameraSplineDefinition;
use pocketmine\network\mcpe\protocol\types\camera\CameraSplineInstruction;

/**
 * @phpstan-extends TypeLayout<CameraSplineDefinition>
 */
class CameraSplineDefinitionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraSplineDefinition{
		$name = $d->string($source->getName());
		$instruction = $d->object($source->getInstruction(), $d->getLayouts()->cameraSplineInstruction);

		return new CameraSplineDefinition($name, $instruction);
	}

	protected function createBlank() : CameraSplineDefinition{
		return new CameraSplineDefinition('', new CameraSplineInstruction(0.0, CameraSetInstructionEaseType::LINEAR, [], [], [], '', false));
	}
}
