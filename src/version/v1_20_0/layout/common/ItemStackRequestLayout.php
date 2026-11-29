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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequest;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestAction;

/**
 * @phpstan-extends TypeLayout<ItemStackRequest>
 */
class ItemStackRequestLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ItemStackRequest{
		$requestId = $d->signedVarInt($source->getRequestId());
		$actions = $d->list($source->getActions(), static fn(PacketDescriber $d, ?ItemStackRequestAction $action) : ItemStackRequestAction => $d->variant($action, $d->getLayouts()->itemStackRequestAction));
		$filterStrings = $d->list($source->getFilterStrings(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$filterStringCause = $d->signedIntLE($source->getFilterStringCause());

		return new ItemStackRequest($requestId, $actions, $filterStrings, $filterStringCause);
	}

	protected function createBlank() : ItemStackRequest{
		return new ItemStackRequest(0, [], [], 0);
	}
}
