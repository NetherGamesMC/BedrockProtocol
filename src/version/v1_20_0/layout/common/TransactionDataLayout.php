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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\inventory\MismatchTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\NormalTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\ReleaseItemTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\TransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemTransactionData;

#[Variants(TransactionData::class, TransactionDataLayout::VARIANTS)]
final class TransactionDataLayout{
	public const VARIANTS = [
		InventoryTransactionPacket::TYPE_NORMAL => [NormalTransactionData::class, NormalTransactionDataLayout::class],
		InventoryTransactionPacket::TYPE_MISMATCH => [MismatchTransactionData::class, MismatchTransactionDataLayout::class],
		InventoryTransactionPacket::TYPE_USE_ITEM => [UseItemTransactionData::class, UseItemTransactionDataLayout::class],
		InventoryTransactionPacket::TYPE_USE_ITEM_ON_ENTITY => [UseItemOnEntityTransactionData::class, UseItemOnEntityTransactionDataLayout::class],
		InventoryTransactionPacket::TYPE_RELEASE_ITEM => [ReleaseItemTransactionData::class, ReleaseItemTransactionDataLayout::class],
	];
}
