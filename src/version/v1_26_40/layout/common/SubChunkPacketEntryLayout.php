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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketEntry;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketHeightMapInfo;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketHeightMapType;
use pocketmine\network\mcpe\protocol\types\SubChunkPositionOffset;

/**
 * @phpstan-extends TypeLayout<SubChunkPacketEntry>
 */
class SubChunkPacketEntryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : SubChunkPacketEntry{
		$offset = $d->object($source->getOffset(), $d->getLayouts()->subChunkPositionOffset);
		$requestResult = $d->unsignedByte($source->getRequestResult());
		$terrainData = $d->optional($source->getTerrainData(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$heightMapType = $d->unsignedByte($source->getHeightMapType());
		$heightMapData = $d->optional($source->getHeightMapData(), static fn(PacketDescriber $d, ?SubChunkPacketHeightMapInfo $v) : SubChunkPacketHeightMapInfo => $d->object($v, $d->getLayouts()->subChunkPacketHeightMapInfo));
		$renderHeightMapType = $d->unsignedByte($source->getRenderHeightMapType());
		$renderHeightMapData = $d->optional($source->getRenderHeightMapData(), static fn(PacketDescriber $d, ?SubChunkPacketHeightMapInfo $v) : SubChunkPacketHeightMapInfo => $d->object($v, $d->getLayouts()->subChunkPacketHeightMapInfo));
		$usedBlobHash = $d->optional($source->getUsedBlobHash(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedLongLE($v));

		return new SubChunkPacketEntry($offset, $requestResult, $terrainData, $heightMapType, $heightMapData, $renderHeightMapType, $renderHeightMapData, $usedBlobHash);
	}

	protected function createBlank() : SubChunkPacketEntry{
		return new SubChunkPacketEntry(new SubChunkPositionOffset(0, 0, 0), 0, null, SubChunkPacketHeightMapType::NO_DATA, null, SubChunkPacketHeightMapType::NO_DATA, null, null);
	}
}
