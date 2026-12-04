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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\inventory\TransactionData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\TransactionDataLayout as Root;

#[OverridesLayout(Root::class)]
#[Variants(TransactionData::class, Root::VARIANTS, id: [TransactionDataLayout::class, 'describeId'])]
final class TransactionDataLayout{

	public static function describeId(PacketDescriber $d, ?int $id) : int{
		$d->dummyOptional();
		$id = $d->unsignedVarInt($id);
		$d->dummyOptional();

		return $id;
	}
}
