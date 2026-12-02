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

namespace pocketmine\network\mcpe\protocol\version\v1_21_80\layout;

use pocketmine\network\mcpe\protocol\CameraAimAssistPresetsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategory;
use pocketmine\network\mcpe\protocol\version\v1_21_60\layout\CameraAimAssistPresetsLayout as Previous;

#[DescribesPacket(CameraAimAssistPresetsPacket::class)]
class CameraAimAssistPresetsLayout extends Previous{

	protected function describeCategories(PacketDescriber $d, CameraAimAssistPresetsPacket $p) : void{
		$p->categories = $d->list($p->categories ?? null, static fn(PacketDescriber $d, ?CameraAimAssistCategory $category) : CameraAimAssistCategory => $d->object($category, $d->getLayouts()->cameraAimAssistCategory));
	}
}
