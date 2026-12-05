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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\SubChunkPacketHeightMapInfo;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\SubChunkPacketHeightMapInfoLayout as Root;

#[OverridesLayout(Root::class)]
class SubChunkPacketHeightMapInfoLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : SubChunkPacketHeightMapInfo{
		$sourceHeights = $source->getHeights();
		$heights = [];
		for($i = 0; $i < 256; ++$i){
			if(($i & 15) === 0){
				$rowLength = $d->unsignedVarInt(16);
				if($rowLength !== 16){
					throw new InvalidPacketDataException("Expected height map row to hold exactly 16 heights, got $rowLength");
				}
			}
			$heights[] = $d->signedByte($sourceHeights[$i] ?? null);
		}

		return new SubChunkPacketHeightMapInfo($heights);
	}
}
