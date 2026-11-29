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

namespace pocketmine\network\mcpe\protocol\types;

/**
 * Spec name: SubChunkPacketData
 */
final class SubChunkPacketEntry{

	public function __construct(
		private SubChunkPositionOffset $offset,
		private int $requestResult,
		private ?string $terrainData,
		private int $heightMapType,
		private ?SubChunkPacketHeightMapInfo $heightMapData,
		private int $renderHeightMapType,
		private ?SubChunkPacketHeightMapInfo $renderHeightMapData,
		private ?int $usedBlobHash
	){
		if($heightMapType === SubChunkPacketHeightMapType::DATA && $heightMapData === null){
			throw new \InvalidArgumentException("Heightmap data type is DATA but no heightmap data was provided");
		}
		if($renderHeightMapType === SubChunkPacketHeightMapType::DATA && $renderHeightMapData === null){
			throw new \InvalidArgumentException("Render heightmap data type is DATA but no render heightmap data was provided");
		}
	}

	public function getOffset() : SubChunkPositionOffset{ return $this->offset; }

	public function getRequestResult() : int{ return $this->requestResult; }

	public function getTerrainData() : ?string{ return $this->terrainData; }

	public function getHeightMapType() : int{ return $this->heightMapType; }

	public function getHeightMapData() : ?SubChunkPacketHeightMapInfo{ return $this->heightMapData; }

	public function getRenderHeightMapType() : int{ return $this->renderHeightMapType; }

	public function getRenderHeightMapData() : ?SubChunkPacketHeightMapInfo{ return $this->renderHeightMapData; }

	public function getUsedBlobHash() : ?int{ return $this->usedBlobHash; }
}
