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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\TrimDataPacket;
use pocketmine\network\mcpe\protocol\types\TrimMaterial;
use pocketmine\network\mcpe\protocol\types\TrimPattern;

/**
 * @phpstan-extends PacketLayout<TrimDataPacket>
 */
#[DescribesPacket(TrimDataPacket::class, id: TrimDataPacket::NETWORK_ID)]
class TrimDataLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->trimPatterns = $d->list(
			$p->trimPatterns ?? null,
			static fn(PacketDescriber $d, ?TrimPattern $item) : TrimPattern => $d->object($item, $d->getLayouts()->trimPattern),
			null, PHP_INT_MAX, 2
		);
		$p->trimMaterials = $d->list(
			$p->trimMaterials ?? null,
			static fn(PacketDescriber $d, ?TrimMaterial $item) : TrimMaterial => $d->object($item, $d->getLayouts()->trimMaterial),
			null, PHP_INT_MAX, 3
		);
	}
}
