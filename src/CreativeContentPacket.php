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
use pocketmine\network\mcpe\protocol\types\inventory\CreativeGroupEntry;
use pocketmine\network\mcpe\protocol\types\inventory\CreativeItemEntry;

#[DescribedFields]
class CreativeContentPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CREATIVE_CONTENT_PACKET;

	public const CATEGORY_CONSTRUCTION = 1;
	public const CATEGORY_NATURE = 2;
	public const CATEGORY_EQUIPMENT = 3;
	public const CATEGORY_ITEMS = 4;

	/**
	 * @var CreativeGroupEntry[]
	 * @phpstan-var list<CreativeGroupEntry>
	 */
	public array $groups = [];
	/**
	 * @var CreativeItemEntry[]
	 * @phpstan-var list<CreativeItemEntry>
	 */
	public array $items;

	/**
	 * @generate-create-func
	 * @param CreativeGroupEntry[] $groups
	 * @param CreativeItemEntry[]  $items
	 * @phpstan-param list<CreativeGroupEntry> $groups
	 * @phpstan-param list<CreativeItemEntry> $items
	 */
	public static function create(array $groups, array $items) : self{
		$result = new self;
		$result->groups = $groups;
		$result->items = $items;
		return $result;
	}

	/**
	 * @return CreativeGroupEntry[]
	 * @phpstan-return list<CreativeGroupEntry>
	 */
	public function getGroups() : array{ return $this->groups; }

	/**
	 * @return CreativeItemEntry[]
	 * @phpstan-return list<CreativeItemEntry>
	 */
	public function getItems() : array{ return $this->items; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCreativeContent($this);
	}
}
