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

namespace pocketmine\network\mcpe\protocol\version\v1_21_120\layout;

use pocketmine\network\mcpe\protocol\CameraInstructionPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\camera\CameraSplineInstruction;
use pocketmine\network\mcpe\protocol\version\v1_21_100\layout\CameraInstructionLayout as Previous;

#[DescribesPacket(CameraInstructionPacket::class)]
class CameraInstructionLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		parent::describe($d, $p);
		$p->spline = $d->optional($p->spline, static fn(PacketDescriber $d, ?CameraSplineInstruction $v) : CameraSplineInstruction => $d->object($v, $d->getLayouts()->cameraSplineInstruction));
		$p->attachToEntity = $d->optional($p->attachToEntity, static fn(PacketDescriber $d, ?int $v) : int => $d->signedLongLE($v));
		$p->detachFromEntity = $d->optional($p->detachFromEntity, static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
	}
}
