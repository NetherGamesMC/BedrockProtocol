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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\SetSpawnPositionPacket;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/**
 * @phpstan-extends PacketLayout<SetSpawnPositionPacket>
 */
#[DescribesPacket(SetSpawnPositionPacket::class, id: 0x26)]
final class SetSpawnPositionLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		[$p->spawnPosition, $p->causingBlockPosition] = $d->mapped(
			isset($p->spawnPosition, $p->causingBlockPosition) ? [$p->spawnPosition, $p->causingBlockPosition] : null,
			self::describeSpawn(...),
			self::decodeSpawn(...),
			self::encodeSpawn(...)
		);
	}

	private static function describeSpawn(PacketDescriber $d, ?BlockPosition $spawn) : BlockPosition{
		return $d->blockPositionBE($spawn);
	}

	/**
	 * @return BlockPosition[]
	 * @phpstan-return array{BlockPosition, BlockPosition}
	 */
	private static function decodeSpawn(BlockPosition $spawn) : array{
		return [$spawn, $spawn];
	}

	/**
	 * @param BlockPosition[] $positions
	 * @phpstan-param array{BlockPosition, BlockPosition} $positions
	 */
	private static function encodeSpawn(array $positions) : BlockPosition{
		return $positions[0];
	}
}
