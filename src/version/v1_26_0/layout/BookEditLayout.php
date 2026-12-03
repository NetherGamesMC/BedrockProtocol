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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout;

use pocketmine\network\mcpe\protocol\BookEditPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<BookEditPacket>
 */
#[DescribesPacket(BookEditPacket::class)]
class BookEditLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->inventorySlot = $d->signedVarInt($p->inventorySlot ?? null);
		$p->type = $d->unsignedVarInt($p->type ?? null);
		switch($p->type){
			case BookEditPacket::TYPE_REPLACE_PAGE:
			case BookEditPacket::TYPE_ADD_PAGE:
				$p->pageNumber = $d->signedVarInt($p->pageNumber ?? null);
				$p->text = $d->string($p->text ?? null);
				$p->photoName = $d->string($p->photoName ?? null);
				break;
			case BookEditPacket::TYPE_DELETE_PAGE:
				$p->pageNumber = $d->signedVarInt($p->pageNumber ?? null);
				break;
			case BookEditPacket::TYPE_SWAP_PAGES:
				$p->pageNumber = $d->signedVarInt($p->pageNumber ?? null);
				$p->secondaryPageNumber = $d->signedVarInt($p->secondaryPageNumber ?? null);
				break;
			case BookEditPacket::TYPE_SIGN_BOOK:
				$p->title = $d->string($p->title ?? null);
				$p->author = $d->string($p->author ?? null);
				$p->xuid = $d->string($p->xuid ?? null);
				break;
			default:
				throw new InvalidPacketDataException("Unknown book edit type $p->type!");
		}
	}
}
