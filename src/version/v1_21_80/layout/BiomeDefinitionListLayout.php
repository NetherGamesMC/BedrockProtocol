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

use pocketmine\network\mcpe\protocol\BiomeDefinitionListPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\biome\BiomeDefinitionData;

/**
 * @phpstan-extends PacketLayout<BiomeDefinitionListPacket>
 */
#[DescribesPacket(BiomeDefinitionListPacket::class)]
class BiomeDefinitionListLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->definitionData = $d->list($p->definitionData, static fn(PacketDescriber $d, ?BiomeDefinitionData $v) : BiomeDefinitionData => $d->object($v, $d->getLayouts()->biomeDefinitionData));
		$p->strings = $d->list($p->strings, static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
	}
}
