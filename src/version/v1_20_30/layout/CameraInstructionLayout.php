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

namespace pocketmine\network\mcpe\protocol\version\v1_20_30\layout;

use pocketmine\network\mcpe\protocol\CameraInstructionPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstruction;

/**
 * @phpstan-extends PacketLayout<CameraInstructionPacket>
 */
#[DescribesPacket(CameraInstructionPacket::class)]
class CameraInstructionLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->set = $d->optional($p->set, static fn(PacketDescriber $d, ?CameraSetInstruction $v) : CameraSetInstruction => $d->object($v, $d->getLayouts()->cameraSetInstruction));
		$p->clear = $d->optional($p->clear, static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
		$p->fade = $d->optional($p->fade, static fn(PacketDescriber $d, ?CameraFadeInstruction $v) : CameraFadeInstruction => $d->object($v, $d->getLayouts()->cameraFadeInstruction));
	}
}
