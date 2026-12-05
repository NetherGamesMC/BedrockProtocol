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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestActionType;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ItemStackRequestActionLayout as Root;
#[OverridesLayout(Root::class)]
#[Variants(ItemStackRequestAction::class, Root::VARIANTS, id: [ItemStackRequestActionLayout::class, 'describeId'])]
final class ItemStackRequestActionLayout{
	public static function describeId(PacketDescriber $d, ?int $id) : int{
		$typeId = $d->unsignedVarInt($id);
		$expectedInnerId = ItemStackRequestActionType::INNER_TYPES[$typeId] ?? throw new InvalidPacketDataException("Item stack request action type $typeId is not supported by this protocol");
		$innerId = $d->unsignedByte($expectedInnerId);
		if($innerId !== $expectedInnerId){
			throw new InvalidPacketDataException("ItemStackRequestAction type mismatch: outer type $typeId, expected inner type $expectedInnerId, actual inner type $innerId");
		}

		return $typeId;
	}
}
