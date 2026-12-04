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
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponse;
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponseContainerInfo;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ItemStackResponseLayout as Root;

#[OverridesLayout(Root::class)]
class ItemStackResponseLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : ItemStackResponse{
		$result = $d->unsignedByte($source->getResult());
		$requestId = $d->signedVarInt($source->getRequestId());
		$containerInfos = $d->doubleOptional($source->getContainerInfos(), static fn(PacketDescriber $d, ?array $infos) : array => $d->list($infos, static fn(PacketDescriber $d, ?ItemStackResponseContainerInfo $v) : ItemStackResponseContainerInfo => $d->object($v, $d->getLayouts()->itemStackResponseContainerInfo)));

		return new ItemStackResponse($result, $requestId, $containerInfos);
	}
}
