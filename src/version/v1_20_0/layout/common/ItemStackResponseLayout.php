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
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponse;
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponseContainerInfo;

/**
 * @phpstan-extends TypeLayout<ItemStackResponse>
 */
class ItemStackResponseLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ItemStackResponse{
		$result = $d->unsignedByte($source->getResult());
		$requestId = $d->signedVarInt($source->getRequestId());
		$containerInfos = $result === ItemStackResponse::RESULT_OK ? $d->list($source->getContainerInfos() ?? [], static fn(PacketDescriber $d, ?ItemStackResponseContainerInfo $v) : ItemStackResponseContainerInfo => $d->object($v, $d->getLayouts()->itemStackResponseContainerInfo)) : null;

		return new ItemStackResponse($result, $requestId, $containerInfos);
	}

	protected function createBlank() : ItemStackResponse{
		return new ItemStackResponse(ItemStackResponse::RESULT_ERROR, 0);
	}
}
