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

namespace pocketmine\network\mcpe\protocol\version\v1_20_50\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\SetPlayerInventoryOptionsPacket;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryLayout;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryLeftTab;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryRightTab;

/**
 * @phpstan-extends PacketLayout<SetPlayerInventoryOptionsPacket>
 */
#[DescribesPacket(SetPlayerInventoryOptionsPacket::class, id: SetPlayerInventoryOptionsPacket::NETWORK_ID)]
class SetPlayerInventoryOptionsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->leftTab = InventoryLeftTab::fromPacket($d->signedVarInt(($p->leftTab ?? null)?->value));
		$p->rightTab = InventoryRightTab::fromPacket($d->signedVarInt(($p->rightTab ?? null)?->value));
		$p->filtering = $d->bool($p->filtering ?? null);
		$p->inventoryLayout = InventoryLayout::fromPacket($d->signedVarInt(($p->inventoryLayout ?? null)?->value));
		$p->craftingLayout = InventoryLayout::fromPacket($d->signedVarInt(($p->craftingLayout ?? null)?->value));
	}
}
