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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsEntry;
use pocketmine\network\mcpe\protocol\types\recipe\MolangItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor;
use pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor;

/**
 * @phpstan-extends TypeLayout<DeprecatedCraftingResultsEntry>
 */
class DeprecatedCraftingResultsEntryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : DeprecatedCraftingResultsEntry{
		$descriptor = $d->nullableVariant($source->getDescriptor(), $d->getLayouts()->normalItemDescriptor);
		if($descriptor !== null && !$descriptor instanceof StringIdMetaItemDescriptor && !$descriptor instanceof TagItemDescriptor && !$descriptor instanceof MolangItemDescriptor){
			throw new InvalidPacketDataException("Item descriptor type " . $descriptor->getDescriptorType()->name . " is not supported by this protocol version");
		}
		$count = $d->unsignedShortLE($source->getCount());
		$blockRuntimeId = $d->unsignedVarInt($source->getBlockRuntimeId());
		$rawExtraData = $d->string($source->getRawExtraData());

		return new DeprecatedCraftingResultsEntry($descriptor, $count, $blockRuntimeId, $rawExtraData);
	}

	protected function createBlank() : DeprecatedCraftingResultsEntry{
		return new DeprecatedCraftingResultsEntry(null, 0, 0, '');
	}
}
