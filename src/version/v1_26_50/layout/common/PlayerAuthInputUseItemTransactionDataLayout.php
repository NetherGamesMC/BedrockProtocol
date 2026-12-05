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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\PlayerAuthInputUseItemTransactionDataLayout as Root;
use pocketmine\network\mcpe\protocol\version\v1_26_50\layout\common\UseItemTransactionDataLayout as Previous;

#[OverridesLayout(Root::class)]
class PlayerAuthInputUseItemTransactionDataLayout extends Previous{

	/**
	 * @param NetworkInventoryAction[] $actions
	 * @phpstan-param list<NetworkInventoryAction> $actions
	 * @return NetworkInventoryAction[]
	 * @phpstan-return list<NetworkInventoryAction>
	 */
	protected function describeActions(PacketDescriber $d, array $actions) : array{
		return $d->list($actions, static fn(PacketDescriber $d, ?NetworkInventoryAction $v) : NetworkInventoryAction => $d->object($v, $d->getLayouts()->playerAuthInputInventoryAction));
	}
}
