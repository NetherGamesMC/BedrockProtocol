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
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\recipe\ItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\MolangItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\MolangItemDescriptorLayout;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\StringIdMetaItemDescriptorLayout;

#[Variants(ItemDescriptor::class, [
	1 => [StringIdMetaItemDescriptor::class, StringIdMetaItemDescriptorLayout::class],
	2 => [MolangItemDescriptor::class, MolangItemDescriptorLayout::class],
	3 => [TagItemDescriptor::class, TagItemDescriptorTagOnlyLayout::class],
], id: [NormalItemDescriptorLayout::class, 'describeId'], nullId: 0)]
final class NormalItemDescriptorLayout{

	public static function describeId(PacketDescriber $d, ?int $id) : int{
		$outer = $d->unsignedVarInt($id);
		$inner = $d->unsignedByte($outer);
		if($inner !== $outer){
			throw new InvalidPacketDataException("Item descriptor type mismatch: outer type $outer, inner type $inner");
		}

		return $outer;
	}
}
