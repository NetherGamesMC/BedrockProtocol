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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\SerializableVoxelShape;

#[DescribedFields]
class VoxelShapesPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::VOXEL_SHAPES_PACKET;

	/**
	 * @var SerializableVoxelShape[]
	 * @phpstan-var list<SerializableVoxelShape>
	 */
	public array $shapes;
	/**
	 * @var int[]
	 * @phpstan-var array<string, int>
	 */
	public array $nameMap;

	public int $customShapeCount;

	/**
	 * @generate-create-func
	 * @param SerializableVoxelShape[] $shapes
	 * @param int[]                    $nameMap
	 * @phpstan-param list<SerializableVoxelShape> $shapes
	 * @phpstan-param array<string, int>           $nameMap
	 */
	public static function create(array $shapes, array $nameMap, int $customShapeCount) : self{
		$result = new self;
		$result->shapes = $shapes;
		$result->nameMap = $nameMap;
		$result->customShapeCount = $customShapeCount;
		return $result;
	}

	/**
	 * @return SerializableVoxelShape[]
	 * @phpstan-return list<SerializableVoxelShape>
	 */
	public function getShapes() : array{ return $this->shapes; }

	/**
	 * @return int[]
	 * @phpstan-return array<string, int>
	 */
	public function getNameMap() : array{ return $this->nameMap; }

	public function getCustomShapeCount() : int{ return $this->customShapeCount; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleVoxelShapes($this);
	}
}
