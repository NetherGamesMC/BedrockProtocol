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
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\ExplodePacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use const PHP_INT_MAX;

/**
 * @phpstan-extends PacketLayout<ExplodePacket>
 */
#[DescribesPacket(ExplodePacket::class, id: 0x15)]
final class ExplodeLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->position = $d->vector3BE($p->position ?? null);
		$p->radius = $d->floatBE($p->radius ?? null);
		$p->records = $d->list($p->records, self::describeRecord(...), self::describeCount(...), PHP_INT_MAX, 3);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedIntBE($count);
	}

	private static function describeRecord(PacketDescriber $d, ?Vector3 $record) : Vector3{
		return new Vector3(
			$d->signedByte($record === null ? null : (int) $record->x),
			$d->signedByte($record === null ? null : (int) $record->y),
			$d->signedByte($record === null ? null : (int) $record->z)
		);
	}
}
