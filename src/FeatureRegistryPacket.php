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
use pocketmine\network\mcpe\protocol\types\FeatureRegistryPacketEntry;

/**
 * Syncs world generator settings from server to client, for client-sided chunk generation.
 */
#[DescribedFields]
class FeatureRegistryPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::FEATURE_REGISTRY_PACKET;

	/**
	 * @var FeatureRegistryPacketEntry[]
	 * @phpstan-var list<FeatureRegistryPacketEntry>
	 */
	public array $entries;

	/**
	 * @generate-create-func
	 * @param FeatureRegistryPacketEntry[] $entries
	 * @phpstan-param list<FeatureRegistryPacketEntry> $entries
	 */
	public static function create(array $entries) : self{
		$result = new self;
		$result->entries = $entries;
		return $result;
	}

	/** @return FeatureRegistryPacketEntry[] */
	public function getEntries() : array{ return $this->entries; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleFeatureRegistry($this);
	}
}
