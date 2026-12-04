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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraFovInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\version\v1_21_100\layout\common\CameraFovInstructionLayout as Root;

#[OverridesLayout(Root::class)]
class CameraFovInstructionLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraFovInstruction{
		$fieldOfView = $d->floatLE($source->getFieldOfView());
		$easeTime = $d->floatLE($source->getEaseTime());
		$easeType = CameraSetInstructionEaseType::fromPacket($d->string($source->getEaseType()->value));
		$clear = $d->bool($source->getClear());

		return new CameraFovInstruction($fieldOfView, $easeTime, $easeType, $clear);
	}
}
