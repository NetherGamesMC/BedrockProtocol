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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\entity\MetadataProperty;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\MetadataPropertyLayout as Root;

#[OverridesLayout(Root::class)]
#[Variants(MetadataProperty::class, Root::VARIANTS, id: [MetadataPropertyLayout::class, 'describeId'])]
final class MetadataPropertyLayout{

	public static function describeId(PacketDescriber $d, ?int $id) : int{
		$id = $d->unsignedVarInt($id);
		$inner = $d->unsignedByte($id);
		if($inner !== $id){
			throw new InvalidPacketDataException("Entity metadata type mismatch: expected $id, got $inner");
		}
		return $id;
	}
}
