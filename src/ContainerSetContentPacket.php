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
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

#[DescribedFields]
class ContainerSetContentPacket extends DataPacket implements ServerboundPacket, ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::CONTAINER_SET_CONTENT_PACKET;

	public const SPECIAL_INVENTORY = 0;
	public const SPECIAL_ARMOR = 0x78;
	public const SPECIAL_CREATIVE = 0x79;
	public const SPECIAL_HOTBAR = 0x7a;

	public int $windowId;
	/**
	 * @var ItemStack[]
	 * @phpstan-var list<ItemStack>
	 */
	public array $slots = [];
	/**
	 * @var int[]
	 * @phpstan-var list<int>
	 */
	public array $hotbar = [];

	/**
	 * @param ItemStack[] $slots
	 * @param int[] $hotbar
	 * @phpstan-param list<ItemStack> $slots
	 * @phpstan-param list<int>       $hotbar
	 */
	public static function create(int $windowId, array $slots, array $hotbar) : self{
		$result = new self;
		$result->windowId = $windowId;
		$result->slots = $slots;
		$result->hotbar = $hotbar;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleContainerSetContent($this);
	}
}
