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
class ReplaceSelectedItemPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::REPLACE_SELECTED_ITEM_PACKET;

	public ItemStack $item;

	public static function create(ItemStack $item) : self{
		$result = new self;
		$result->item = $item;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleReplaceSelectedItem($this);
	}
}
