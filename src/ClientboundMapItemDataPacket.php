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
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\DimensionIds;
use pocketmine\network\mcpe\protocol\types\MapDecoration;
use pocketmine\network\mcpe\protocol\types\MapImage;
use pocketmine\network\mcpe\protocol\types\MapTrackedObject;

#[DescribedFields]
class ClientboundMapItemDataPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_MAP_ITEM_DATA_PACKET;

	/** Wire bitflags used before 1.26.40 (derived from which fields are non-null) */
	public const BITFLAG_TEXTURE_UPDATE = 0x02;
	public const BITFLAG_DECORATION_UPDATE = 0x04;
	public const BITFLAG_MAP_CREATION = 0x08;

	public int $mapId;
	/**
	 * <= ProtocolInfo::PROTOCOL_1_26_30: the decoded BITFLAG_* value. Only populated when decoding those protocols and
	 * ignored when encoding (the flags are derived from which fields are set).
	 */
	public int $type = 0;
	public int $dimensionId = DimensionIds::OVERWORLD;
	public bool $isLocked = false;
	public BlockPosition $origin;

	/**
	 * @var int[]
	 * @phpstan-var list<int>
	 */
	public ?array $parentMapIds = null;
	public ?int $scale = null;

	/**
	 * @var MapTrackedObject[]
	 * @phpstan-var list<MapTrackedObject>
	 */
	public ?array $trackedEntities = null;
	/**
	 * @var MapDecoration[]
	 * @phpstan-var list<MapDecoration>
	 */
	public ?array $decorations = null;

	public ?int $xOffset = null;
	public ?int $yOffset = null;
	public ?MapImage $colors = null;

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundMapItemData($this);
	}
}
