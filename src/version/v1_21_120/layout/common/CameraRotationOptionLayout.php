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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraRotationOption;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;

/**
 * @phpstan-extends TypeLayout<CameraRotationOption>
 */
class CameraRotationOptionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : CameraRotationOption{
		$value = $d->vector3($source->getValue());
		$time = $d->floatLE($source->getTime());

		return new CameraRotationOption($value, $time, CameraSetInstructionEaseType::LINEAR);
	}

	protected function createBlank() : CameraRotationOption{
		return new CameraRotationOption(new Vector3(0, 0, 0), 0.0, CameraSetInstructionEaseType::LINEAR);
	}
}
