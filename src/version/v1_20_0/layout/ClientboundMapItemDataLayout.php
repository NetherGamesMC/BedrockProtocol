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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\ClientboundMapItemDataPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\MapDecoration;
use pocketmine\network\mcpe\protocol\types\MapImage;
use pocketmine\network\mcpe\protocol\types\MapTrackedObject;
use function array_chunk;

/**
 * @phpstan-extends PacketLayout<ClientboundMapItemDataPacket>
 */
#[DescribesPacket(ClientboundMapItemDataPacket::class, id: ClientboundMapItemDataPacket::NETWORK_ID)]
class ClientboundMapItemDataLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->mapId = $d->actorUniqueId($p->mapId ?? null);
		$p->type = $this->describeFlags($d, $p);
		$p->dimensionId = $d->unsignedByte($p->dimensionId);
		$p->isLocked = $d->bool($p->isLocked);
		$p->origin = $d->blockPosition($p->origin ?? null);
		if(($p->type & ClientboundMapItemDataPacket::BITFLAG_MAP_CREATION) !== 0){
			$p->parentMapIds = $d->list($p->parentMapIds, static fn(PacketDescriber $d, ?int $id) : int => $d->actorUniqueId($id));
		}
		if(($p->type & (ClientboundMapItemDataPacket::BITFLAG_MAP_CREATION | ClientboundMapItemDataPacket::BITFLAG_DECORATION_UPDATE | ClientboundMapItemDataPacket::BITFLAG_TEXTURE_UPDATE)) !== 0){
			$p->scale = $d->unsignedByte($p->scale ?? 0);
		}
		if(($p->type & ClientboundMapItemDataPacket::BITFLAG_DECORATION_UPDATE) !== 0){
			$p->trackedEntities = $d->list($p->trackedEntities ?? [], static fn(PacketDescriber $d, ?MapTrackedObject $object) : MapTrackedObject => $d->object($object, $d->getLayouts()->mapTrackedObject));
			$p->decorations = $d->list($p->decorations ?? [], static fn(PacketDescriber $d, ?MapDecoration $decoration) : MapDecoration => $d->object($decoration, $d->getLayouts()->mapDecoration));
		}
		if(($p->type & ClientboundMapItemDataPacket::BITFLAG_TEXTURE_UPDATE) !== 0){
			$width = $d->signedVarInt($p->colors?->getWidth());
			$height = $d->signedVarInt($p->colors?->getHeight());
			$p->xOffset = $d->signedVarInt($p->xOffset ?? 0);
			$p->yOffset = $d->signedVarInt($p->yOffset ?? 0);
			$p->colors = $this->describeImage($d, $p->colors, $width, $height);
		}
	}

	protected function describeFlags(PacketDescriber $d, ClientboundMapItemDataPacket $p) : int{
		return $d->unsignedVarInt(self::flagsOf($p));
	}

	private static function flagsOf(ClientboundMapItemDataPacket $p) : int{
		$flags = 0;
		if(($p->parentMapIds ?? []) !== []){
			$flags |= ClientboundMapItemDataPacket::BITFLAG_MAP_CREATION;
		}
		if(($p->decorations ?? []) !== [] || ($p->trackedEntities ?? []) !== []){
			$flags |= ClientboundMapItemDataPacket::BITFLAG_DECORATION_UPDATE;
		}
		if($p->colors !== null){
			$flags |= ClientboundMapItemDataPacket::BITFLAG_TEXTURE_UPDATE;
		}
		return $flags;
	}

	protected function describeImage(PacketDescriber $d, ?MapImage $image, int $width, int $height) : MapImage{
		$flat = [];
		if($image !== null){
			foreach($image->getPixels() as $row){
				foreach($row as $pixel){
					$flat[] = $pixel;
				}
			}
		}
		$flat = $this->describePixels($d, $image === null ? null : $flat, static function(PacketDescriber $d, ?int $count) use ($width, $height) : int{
			$count = $d->unsignedVarInt($count ?? $width * $height);
			if($count !== $width * $height){
				throw new InvalidPacketDataException("Expected colour count of " . ($height * $width) . " (height $height * width $width), got $count");
			}
			return $count;
		});

		return new MapImage($width <= 0 || $height <= 0 ? [] : array_chunk($flat, $width));
	}

	/**
	 * @param Color[]|null $pixels
	 * @phpstan-param list<Color>|null $pixels
	 * @phpstan-param \Closure(PacketDescriber, int|null) : int $count
	 * @return Color[]
	 * @phpstan-return list<Color>
	 */
	protected function describePixels(PacketDescriber $d, ?array $pixels, \Closure $count) : array{
		return $d->list($pixels, static fn(PacketDescriber $d, ?Color $pixel) : Color => $d->colorRgbaFlippedVarInt($pixel), $count, MapImage::MAX_WIDTH * MapImage::MAX_HEIGHT, 1);
	}
}
