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
use pocketmine\network\mcpe\protocol\AddActorPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\entity\Attribute;
use pocketmine\network\mcpe\protocol\types\entity\EntityLink;
use pocketmine\network\mcpe\protocol\version\v0_15_10\AttributeNames;

/**
 * @phpstan-extends PacketLayout<AddActorPacket>
 */
#[DescribesPacket(AddActorPacket::class, id: 0x0b)]
final class AddActorLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->typeId = $d->signedIntBE($p->typeId);
		$p->position = $d->vector3BE($p->position ?? null);
		$p->motion = $d->vector3BE($p->motion ?? new Vector3(0, 0, 0));
		$p->yaw = $d->mapped($p->yaw, self::describeRotation(...), self::decodeRotation(...), self::encodeRotation(...));
		$p->pitch = $d->mapped($p->pitch, self::describeRotation(...), self::decodeRotation(...), self::encodeRotation(...));
		$p->attributes = $d->list($p->attributes, self::describeAttribute(...), self::describeAttributeCount(...), 0xffff, 14);
		$p->metadata = $d->packedEntityMetadata($p->metadata);
		$p->links = $d->list($p->links, self::describeLink(...), self::describeCount(...), 0xffff, 17);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedShortBE($count);
	}

	private static function describeRotation(PacketDescriber $d, ?float $rotation) : float{
		return $d->floatBE($rotation);
	}

	private static function decodeRotation(float $rotation) : float{
		return $rotation * (360 / 256);
	}

	private static function encodeRotation(float $rotation) : float{
		return $rotation * (256 / 360);
	}

	private static function describeAttributeCount(PacketDescriber $d, ?int $count) : int{
		return $d->signedIntBE($count);
	}

	private static function describeNameLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	private static function describeAttribute(PacketDescriber $d, ?Attribute $attribute) : Attribute{
		$name = $d->string($attribute === null ? null : AttributeNames::toWire($attribute->getId()), self::describeNameLength(...));
		$min = $d->floatBE($attribute?->getMin());
		$current = $d->floatBE($attribute?->getCurrent());
		$max = $d->floatBE($attribute?->getMax());
		return new Attribute(AttributeNames::fromWire($name), $min, $max, $current);
	}

	private static function describeLink(PacketDescriber $d, ?EntityLink $link) : EntityLink{
		return $d->object($link, $d->getLayouts()->entityLink);
	}
}
