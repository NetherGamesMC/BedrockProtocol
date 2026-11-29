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
use pocketmine\network\mcpe\protocol\DimensionDataPacket;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\DimensionData;
use pocketmine\network\mcpe\protocol\types\DimensionNameIds;
use function in_array;

/**
 * @phpstan-extends PacketLayout<DimensionDataPacket>
 */
#[DescribesPacket(DimensionDataPacket::class, id: DimensionDataPacket::NETWORK_ID)]
class DimensionDataLayout extends PacketLayout{
	private const DIMENSION_NAMES = [DimensionNameIds::OVERWORLD, DimensionNameIds::NETHER, DimensionNameIds::THE_END];

	private static function checkDimensionName(string $name) : string{
		if(!in_array($name, self::DIMENSION_NAMES, true)){
			throw new InvalidPacketDataException("Invalid dimension name ID \"$name\"");
		}
		return $name;
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->definitions = $d->map(
			$p->definitions ?? null,
			static fn(PacketDescriber $d, ?string $name) : string => $d->mapped($name, static fn(PacketDescriber $d, ?string $name) : string => $d->string($name), self::checkDimensionName(...), static fn(string $name) : string => $name),
			static fn(PacketDescriber $d, ?DimensionData $data) : DimensionData => $d->object($data, $d->getLayouts()->dimensionDefinition),
			null,
			PHP_INT_MAX,
			4
		);
	}
}
