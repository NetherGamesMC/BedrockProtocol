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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\SerializableVoxelShape;
use pocketmine\network\mcpe\protocol\VoxelShapesPacket;

/**
 * @phpstan-extends PacketLayout<VoxelShapesPacket>
 */
#[DescribesPacket(VoxelShapesPacket::class, id: VoxelShapesPacket::NETWORK_ID)]
class VoxelShapesLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->shapes = $d->list($p->shapes ?? null, static fn(PacketDescriber $d, ?SerializableVoxelShape $shape) : SerializableVoxelShape => $d->object($shape, $d->getLayouts()->serializableVoxelShape));
		$p->nameMap = $d->map($p->nameMap ?? null, static fn(PacketDescriber $d, ?string $name) : string => $d->string($name), static fn(PacketDescriber $d, ?int $id) : int => $d->unsignedShortLE($id), null, PHP_INT_MAX, 3);
	}
}
