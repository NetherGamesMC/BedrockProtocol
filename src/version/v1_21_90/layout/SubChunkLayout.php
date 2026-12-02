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

namespace pocketmine\network\mcpe\protocol\version\v1_21_90\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\SubChunkPacket;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketEntry;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketHeightMapType;
use pocketmine\network\mcpe\protocol\types\SubChunkRequestResult;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\SubChunkLayout as Previous;

#[DescribesPacket(SubChunkPacket::class)]
class SubChunkLayout extends Previous{

	protected function describeEntry(PacketDescriber $d, ?SubChunkPacketEntry $entry, bool $cacheEnabled) : SubChunkPacketEntry{
		$offset = $d->object($entry?->getOffset(), $d->getLayouts()->subChunkPositionOffset);
		$requestResult = $d->unsignedByte($entry?->getRequestResult());
		$terrainData = !$cacheEnabled || $requestResult !== SubChunkRequestResult::SUCCESS_ALL_AIR ? $d->string($entry?->getTerrainData() ?? "") : null;
		$heightMapType = $d->unsignedByte($entry?->getHeightMapType());
		if($heightMapType > SubChunkPacketHeightMapType::ALL_TOO_LOW){
			throw new InvalidPacketDataException("Unknown heightmap data type $heightMapType");
		}
		$heightMapData = $heightMapType === SubChunkPacketHeightMapType::DATA ? $d->object($entry?->getHeightMapData(), $d->getLayouts()->subChunkPacketHeightMapInfo) : null;
		$renderHeightMapType = $d->unsignedByte($entry?->getRenderHeightMapType());
		if($renderHeightMapType > SubChunkPacketHeightMapType::ALL_COPIED){
			throw new InvalidPacketDataException("Unknown render heightmap data type $renderHeightMapType");
		}
		$renderHeightMapData = $renderHeightMapType === SubChunkPacketHeightMapType::DATA ? $d->object($entry?->getRenderHeightMapData(), $d->getLayouts()->subChunkPacketHeightMapInfo) : null;
		$usedBlobHash = $cacheEnabled ? $d->unsignedLongLE($entry?->getUsedBlobHash()) : null;

		return new SubChunkPacketEntry($offset, $requestResult, $terrainData, $heightMapType, $heightMapData, $renderHeightMapType, $renderHeightMapData, $usedBlobHash);
	}
}
