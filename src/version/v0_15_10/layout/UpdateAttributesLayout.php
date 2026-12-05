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
use pocketmine\network\mcpe\protocol\types\entity\UpdateAttribute;
use pocketmine\network\mcpe\protocol\UpdateAttributesPacket;
use pocketmine\network\mcpe\protocol\version\v0_15_10\AttributeNames;

/**
 * @phpstan-extends PacketLayout<UpdateAttributesPacket>
 */
#[DescribesPacket(UpdateAttributesPacket::class, id: 0x1a)]
final class UpdateAttributesLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->entries = $d->list($p->entries, self::describeAttribute(...), self::describeCount(...), 0xffff, 14);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedShortBE($count);
	}

	private static function describeNameLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	private static function describeAttribute(PacketDescriber $d, ?UpdateAttribute $attribute) : UpdateAttribute{
		$min = $d->floatBE($attribute?->getMin());
		$max = $d->floatBE($attribute?->getMax());
		$current = $d->floatBE($attribute?->getCurrent());
		$name = $d->string($attribute === null ? null : AttributeNames::toWire($attribute->getId()), self::describeNameLength(...));
		return new UpdateAttribute(AttributeNames::fromWire($name), $min, $max, $current, $min, $max, $current, []);
	}
}
