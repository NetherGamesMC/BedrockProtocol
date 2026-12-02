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

namespace pocketmine\network\mcpe\protocol\version\v1_21_90\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PrimitiveShapesPacket;
use pocketmine\network\mcpe\protocol\types\shape\PacketShapeData;

/**
 * @phpstan-extends PacketLayout<PrimitiveShapesPacket>
 */
#[DescribesPacket(PrimitiveShapesPacket::class, id: PrimitiveShapesPacket::NETWORK_ID)]
class PrimitiveShapesLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->shapes = $d->list($p->shapes ?? null, static fn(PacketDescriber $d, ?PacketShapeData $shape) : PacketShapeData => $d->object($shape, $d->getLayouts()->packetShapeData));
	}
}
