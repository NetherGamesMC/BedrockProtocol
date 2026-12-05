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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\ClientboundMapItemDataPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\MapDecoration;
use pocketmine\network\mcpe\protocol\types\MapImage;
use function array_chunk;

/**
 * @phpstan-extends PacketLayout<ClientboundMapItemDataPacket>
 */
#[DescribesPacket(ClientboundMapItemDataPacket::class, id: 0x3b)]
final class ClientboundMapItemDataLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		if(($p->trackedEntities ?? []) !== []){
			throw new InvalidPacketDataException("Tracked entities cannot be sent in this protocol");
		}
		$p->mapId = $d->signedLongBE($p->mapId ?? null);
		$p->type = $this->describeFlags($d, $p);
		if(($p->type & ClientboundMapItemDataPacket::BITFLAG_MAP_CREATION) !== 0){
			$p->parentMapIds = $d->list($p->parentMapIds, self::describeMapId(...), self::describeMapCount(...), 255, 8);
		}
		if(($p->type & (ClientboundMapItemDataPacket::BITFLAG_DECORATION_UPDATE | ClientboundMapItemDataPacket::BITFLAG_TEXTURE_UPDATE)) !== 0){
			$p->scale = $d->unsignedByte($p->scale ?? 0);
		}
		if(($p->type & ClientboundMapItemDataPacket::BITFLAG_DECORATION_UPDATE) !== 0){
			$p->decorations = $d->list($p->decorations ?? [], self::describeDecoration(...), self::describeDecorationCount(...), 256, 5);
		}
		if(($p->type & ClientboundMapItemDataPacket::BITFLAG_TEXTURE_UPDATE) !== 0){
			$width = $d->signedIntBE($p->colors?->getWidth());
			$height = $d->signedIntBE($p->colors?->getHeight());
			$p->xOffset = $d->signedIntBE($p->xOffset ?? 0);
			$p->yOffset = $d->signedIntBE($p->yOffset ?? 0);
			$p->colors = $this->describeImage($d, $p->colors, $width, $height);
		}
	}

	private function describeFlags(PacketDescriber $d, ClientboundMapItemDataPacket $p) : int{
		return $d->signedIntBE(self::flagsOf($p));
	}

	private static function flagsOf(ClientboundMapItemDataPacket $p) : int{
		$flags = 0;
		if($p->parentMapIds !== null){
			$flags |= ClientboundMapItemDataPacket::BITFLAG_MAP_CREATION;
		}
		if(($p->decorations ?? []) !== []){
			$flags |= ClientboundMapItemDataPacket::BITFLAG_DECORATION_UPDATE;
		}
		if($p->colors !== null){
			$flags |= ClientboundMapItemDataPacket::BITFLAG_TEXTURE_UPDATE;
		}
		return $flags;
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	private static function describeMapId(PacketDescriber $d, ?int $mapId) : int{
		return $d->signedLongBE($mapId);
	}

	private static function describeMapCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedByte($count === null ? null : $count + 1) - 1;
	}

	private static function describeDecorationCount(PacketDescriber $d, ?int $count) : int{
		return $d->signedIntBE($count);
	}

	private static function describeDecoration(PacketDescriber $d, ?MapDecoration $decoration) : MapDecoration{
		if($decoration !== null && ($decoration->getIcon() > 0xf || $decoration->getRotation() > 0xf)){
			throw new InvalidPacketDataException("The icon and the rotation of a decoration have to fit in 4 bits in this protocol");
		}
		$iconAndRotation = $d->unsignedShortBE($decoration === null ? null : ($decoration->getIcon() << 4 | $decoration->getRotation()));
		$xOffset = $d->unsignedByte($decoration?->getXOffset());
		$yOffset = $d->unsignedByte($decoration?->getYOffset());
		$label = $d->string($decoration?->getLabel(), self::describeLength(...));
		return new MapDecoration($iconAndRotation >> 4 & 0xf, $iconAndRotation & 0xf, $xOffset, $yOffset, $label, new Color(0, 0, 0, 0));
	}

	private static function describePixel(PacketDescriber $d, ?Color $pixel) : Color{
		return $d->color($pixel);
	}

	private function describeImage(PacketDescriber $d, ?MapImage $image, int $width, int $height) : MapImage{
		$flat = null;
		if($image !== null){
			$flat = [];
			foreach($image->getPixels() as $row){
				foreach($row as $pixel){
					$flat[] = $pixel;
				}
			}
		}
		$flat = $d->list($flat, self::describePixel(...), static function(PacketDescriber $d, ?int $count) use ($width, $height) : int{
			if($count !== null && $count !== $width * $height){
				throw new InvalidPacketDataException("Expected colour count of " . ($height * $width) . " (height $height * width $width), got $count");
			}
			return $width * $height;
		}, MapImage::MAX_WIDTH * MapImage::MAX_HEIGHT, 4);

		return new MapImage($width <= 0 || $height <= 0 ? [] : array_chunk($flat, $width));
	}
}
