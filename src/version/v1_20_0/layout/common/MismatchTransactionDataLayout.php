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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\MismatchTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use function count;

/**
 * @phpstan-extends TypeLayout<MismatchTransactionData>
 */
class MismatchTransactionDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : MismatchTransactionData{
		$actions = $d->list($source->getActions(), static fn(PacketDescriber $d, ?NetworkInventoryAction $v) : NetworkInventoryAction => $d->object($v, $d->getLayouts()->networkInventoryAction));
		if(count($actions) > 0){
			throw new InvalidPacketDataException("Mismatch transaction type should not have any actions associated with it, but got " . count($actions));
		}

		return MismatchTransactionData::new();
	}

	protected function createBlank() : MismatchTransactionData{
		return MismatchTransactionData::new();
	}
}
