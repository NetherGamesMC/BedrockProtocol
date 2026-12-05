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
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\UpdateBlockPacket;

/**
 * @phpstan-extends PacketLayout<UpdateBlockPacket>
 */
#[DescribesPacket(UpdateBlockPacket::class, id: 0x13)]
final class UpdateBlockLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->blockPosition = $d->mapped($p->blockPosition ?? null, self::describeCoordinates(...), self::decodePosition(...), self::encodePosition(...));
		[$p->blockRuntimeId, $p->flags] = $d->mapped(
			isset($p->blockRuntimeId) ? [$p->blockRuntimeId, $p->flags] : null,
			self::describeBlock(...),
			self::decodeBlock(...),
			self::encodeBlock(...)
		);
	}

	/**
	 * @param int[]|null $coordinates
	 * @phpstan-param array{int, int, int}|null $coordinates
	 * @return int[]
	 * @phpstan-return array{int, int, int}
	 */
	private static function describeCoordinates(PacketDescriber $d, ?array $coordinates) : array{
		return [$d->signedIntBE($coordinates[0] ?? null), $d->signedIntBE($coordinates[1] ?? null), $d->unsignedByte($coordinates[2] ?? null)];
	}

	/**
	 * @param int[] $coordinates
	 * @phpstan-param array{int, int, int} $coordinates
	 */
	private static function decodePosition(array $coordinates) : BlockPosition{
		return new BlockPosition($coordinates[0], $coordinates[2], $coordinates[1]);
	}

	/**
	 * @return int[]
	 * @phpstan-return array{int, int, int}
	 */
	private static function encodePosition(BlockPosition $position) : array{
		return [$position->getX(), $position->getZ(), $position->getY()];
	}

	/**
	 * @param int[]|null $block
	 * @phpstan-param array{int, int}|null $block
	 * @return int[]
	 * @phpstan-return array{int, int}
	 */
	private static function describeBlock(PacketDescriber $d, ?array $block) : array{
		return [$d->unsignedByte($block[0] ?? null), $d->unsignedByte($block[1] ?? null)];
	}

	/**
	 * @param int[] $block
	 * @phpstan-param array{int, int} $block
	 * @return int[]
	 * @phpstan-return array{int, int}
	 */
	private static function decodeBlock(array $block) : array{
		return [($block[0] << 4) | ($block[1] & 0x0f), $block[1] >> 4];
	}

	/**
	 * @param int[] $block
	 * @phpstan-param array{int, int} $block
	 * @return int[]
	 * @phpstan-return array{int, int}
	 */
	private static function encodeBlock(array $block) : array{
		return [$block[0] >> 4, (($block[1] & 0x0f) << 4) | ($block[0] & 0x0f)];
	}
}
