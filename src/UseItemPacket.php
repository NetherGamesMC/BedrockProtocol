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
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;

#[DescribedFields]
class UseItemPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = V0_15_10PacketIds::USE_ITEM_PACKET;

	public BlockPosition $blockPosition;
	public int $face;
	public Vector3 $clickPosition;
	public Vector3 $playerPosition;
	public int $hotbarSlot;
	public ItemStack $item;

	public static function create(BlockPosition $blockPosition, int $face, Vector3 $clickPosition, Vector3 $playerPosition, int $hotbarSlot, ItemStack $item) : self{
		$result = new self;
		$result->blockPosition = $blockPosition;
		$result->face = $face;
		$result->clickPosition = $clickPosition;
		$result->playerPosition = $playerPosition;
		$result->hotbarSlot = $hotbarSlot;
		$result->item = $item;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleUseItem($this);
	}
}
