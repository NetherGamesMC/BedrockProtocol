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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\SubChunkPacket;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketEntry;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketHeightMapType;
use pocketmine\network\mcpe\protocol\types\SubChunkRequestResult;

/**
 * @phpstan-extends PacketLayout<SubChunkPacket>
 */
#[DescribesPacket(SubChunkPacket::class, id: SubChunkPacket::NETWORK_ID)]
class SubChunkLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->cacheEnabled = $d->bool($p->cacheEnabled ?? null);
		$p->dimension = $d->signedVarInt($p->dimension ?? null);
		$this->describePosition($d, $p);
		$this->describeEntries($d, $p);
	}

	protected function describePosition(PacketDescriber $d, SubChunkPacket $p) : void{
		$p->baseSubChunkPosition = $d->object($p->baseSubChunkPosition ?? null, $d->getLayouts()->subChunkPositionVarInts);
	}

	protected function describeEntries(PacketDescriber $d, SubChunkPacket $p) : void{
		$cacheEnabled = $p->cacheEnabled;
		$p->entries = $d->list($p->entries ?? null, fn(PacketDescriber $d, ?SubChunkPacketEntry $entry) : SubChunkPacketEntry => $this->describeEntry($d, $entry, $cacheEnabled), static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count));
	}

	protected function describeEntry(PacketDescriber $d, ?SubChunkPacketEntry $entry, bool $cacheEnabled) : SubChunkPacketEntry{
		$offset = $d->object($entry?->getOffset(), $d->getLayouts()->subChunkPositionOffset);
		$requestResult = $d->unsignedByte($entry?->getRequestResult());
		$terrainData = !$cacheEnabled || $requestResult !== SubChunkRequestResult::SUCCESS_ALL_AIR ? $d->string($entry?->getTerrainData() ?? "") : null;
		$heightMapType = $d->unsignedByte($entry?->getHeightMapType());
		if($heightMapType > SubChunkPacketHeightMapType::ALL_TOO_LOW){
			throw new InvalidPacketDataException("Unknown heightmap data type $heightMapType");
		}
		$heightMapData = $heightMapType === SubChunkPacketHeightMapType::DATA ? $d->object($entry?->getHeightMapData(), $d->getLayouts()->subChunkPacketHeightMapInfo) : null;
		$renderHeightMapType = SubChunkPacketHeightMapType::ALL_COPIED;
		$renderHeightMapData = null;
		$usedBlobHash = $cacheEnabled ? $d->unsignedLongLE($entry?->getUsedBlobHash()) : null;

		return new SubChunkPacketEntry($offset, $requestResult, $terrainData, $heightMapType, $heightMapData, $renderHeightMapType, $renderHeightMapData, $usedBlobHash);
	}
}
