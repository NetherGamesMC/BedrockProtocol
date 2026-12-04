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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\ClientboundMapItemDataPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\MapDecoration;
use pocketmine\network\mcpe\protocol\types\MapImage;
use pocketmine\network\mcpe\protocol\types\MapTrackedObject;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\ClientboundMapItemDataLayout as Previous;

#[DescribesPacket(ClientboundMapItemDataPacket::class)]
class ClientboundMapItemDataLayout extends Previous{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mapId = $d->actorUniqueId($p->mapId ?? null);
		$p->dimensionId = $d->unsignedByte($p->dimensionId);
		$p->isLocked = $d->bool($p->isLocked);
		$p->origin = $d->blockPosition($p->origin ?? null);
		$p->parentMapIds = $d->optional($p->parentMapIds, static fn(PacketDescriber $d, ?array $ids) : array => $d->list($ids, static fn(PacketDescriber $d, ?int $id) : int => $d->actorUniqueId($id)));
		$p->scale = $d->optional($p->scale, static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedByte($v));
		$p->trackedEntities = $d->optional($p->trackedEntities, static fn(PacketDescriber $d, ?array $objects) : array => $d->list($objects, static fn(PacketDescriber $d, ?MapTrackedObject $object) : MapTrackedObject => $d->object($object, $d->getLayouts()->mapTrackedObject)));
		$p->decorations = $d->optional($p->decorations, static fn(PacketDescriber $d, ?array $decorations) : array => $d->list($decorations, static fn(PacketDescriber $d, ?MapDecoration $decoration) : MapDecoration => $d->object($decoration, $d->getLayouts()->mapDecoration)));
		$width = $d->optional($p->colors?->getWidth(), static fn(PacketDescriber $d, ?int $v) : int => $d->signedVarInt($v));
		$height = $d->optional($p->colors?->getHeight(), static fn(PacketDescriber $d, ?int $v) : int => $d->signedVarInt($v));
		$p->xOffset = $d->optional($p->xOffset, static fn(PacketDescriber $d, ?int $v) : int => $d->signedVarInt($v));
		$p->yOffset = $d->optional($p->yOffset, static fn(PacketDescriber $d, ?int $v) : int => $d->signedVarInt($v));
		$p->colors = $d->optional($p->colors, fn(PacketDescriber $d, ?MapImage $image) : MapImage => $this->describeImage($d, $image, $width ?? throw new InvalidPacketDataException("Expected both width and height to be present if colors are present"), $height ?? throw new InvalidPacketDataException("Expected both width and height to be present if colors are present")));
		if($p->colors === null && ($p->xOffset !== null || $p->yOffset !== null)){
			throw new InvalidPacketDataException("Expected both xOffset and yOffset to be null if colors are null");
		}
	}

	protected function describePixels(PacketDescriber $d, ?array $pixels, \Closure $count) : array{
		return $d->list($pixels, static fn(PacketDescriber $d, ?Color $pixel) : Color => $d->colorRgbaBE($pixel), $count, MapImage::MAX_WIDTH * MapImage::MAX_HEIGHT, 1);
	}
}
