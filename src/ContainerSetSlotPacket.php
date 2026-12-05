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
class ContainerSetSlotPacket extends DataPacket implements ServerboundPacket, ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::CONTAINER_SET_SLOT_PACKET;

	public int $windowId;
	public int $slot;
	public int $hotbarSlot;
	public ItemStack $item;

	public static function create(int $windowId, int $slot, int $hotbarSlot, ItemStack $item) : self{
		$result = new self;
		$result->windowId = $windowId;
		$result->slot = $slot;
		$result->hotbarSlot = $hotbarSlot;
		$result->item = $item;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleContainerSetSlot($this);
	}
}
