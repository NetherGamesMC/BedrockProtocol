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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout;

use pocketmine\network\mcpe\protocol\CameraAimAssistActorPriorityPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistActorPriorityData;

/**
 * @phpstan-extends PacketLayout<CameraAimAssistActorPriorityPacket>
 */
#[DescribesPacket(CameraAimAssistActorPriorityPacket::class, id: CameraAimAssistActorPriorityPacket::NETWORK_ID)]
class CameraAimAssistActorPriorityLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->priorityData = $d->list(
			$p->priorityData ?? null,
			static fn(PacketDescriber $d, ?CameraAimAssistActorPriorityData $item) : CameraAimAssistActorPriorityData => $d->object($item, $d->getLayouts()->cameraAimAssistActorPriorityData),
			null, PHP_INT_MAX, 16
		);
	}
}
