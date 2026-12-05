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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\AddPaintingPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<AddPaintingPacket>
 */
#[DescribesPacket(AddPaintingPacket::class, id: 0x14)]
final class AddPaintingLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->position = $d->mapped($p->position ?? null, self::describeCoordinates(...), self::decodePosition(...), self::encodePosition(...));
		$p->direction = $d->signedIntBE($p->direction ?? null);
		$p->title = $d->string($p->title ?? null, self::describeLength(...));
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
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
	private static function decodePosition(array $coordinates) : Vector3{
		return new Vector3($coordinates[0], $coordinates[1], $coordinates[2]);
	}

	/**
	 * @return int[]
	 * @phpstan-return array{int, int, int}
	 */
	private static function encodePosition(Vector3 $position) : array{
		return [(int) $position->x, (int) $position->y, (int) $position->z];
	}
}
