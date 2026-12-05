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
use pocketmine\network\mcpe\protocol\ItemFrameDropItemPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/**
 * @phpstan-extends PacketLayout<ItemFrameDropItemPacket>
 */
#[DescribesPacket(ItemFrameDropItemPacket::class, id: 0x3f)]
final class ItemFrameDropItemLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->blockPosition = $d->mapped($p->blockPosition ?? null, self::describeCoordinates(...), self::decodePosition(...), self::encodePosition(...));
		$p->item = $d->shortIdItemStack($p->item ?? null);
	}

	/**
	 * @param int[]|null $coordinates
	 * @phpstan-param array{int, int, int}|null $coordinates
	 * @return int[]
	 * @phpstan-return array{int, int, int}
	 */
	private static function describeCoordinates(PacketDescriber $d, ?array $coordinates) : array{
		return [$d->signedIntBE($coordinates[0] ?? null), $d->signedIntBE($coordinates[1] ?? null), $d->signedIntBE($coordinates[2] ?? null)];
	}

	/**
	 * @param int[] $coordinates
	 * @phpstan-param array{int, int, int} $coordinates
	 */
	private static function decodePosition(array $coordinates) : BlockPosition{
		return new BlockPosition($coordinates[2], $coordinates[1], $coordinates[0]);
	}

	/**
	 * @return int[]
	 * @phpstan-return array{int, int, int}
	 */
	private static function encodePosition(BlockPosition $position) : array{
		return [$position->getZ(), $position->getY(), $position->getX()];
	}
}
