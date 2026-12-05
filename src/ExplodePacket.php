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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;

#[DescribedFields]
class ExplodePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::EXPLODE_PACKET;

	public Vector3 $position;
	public float $radius;
	/**
	 * @var Vector3[]
	 * @phpstan-var list<Vector3>
	 */
	public array $records = [];

	/**
	 * @param Vector3[] $records
	 * @phpstan-param list<Vector3> $records
	 */
	public static function create(Vector3 $position, float $radius, array $records) : self{
		$result = new self;
		$result->position = $position;
		$result->radius = $radius;
		$result->records = $records;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleExplode($this);
	}
}
