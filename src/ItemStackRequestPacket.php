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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequest;

#[DescribedFields]
class ItemStackRequestPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::ITEM_STACK_REQUEST_PACKET;

	/**
	 * @var ItemStackRequest[]
	 * @phpstan-var list<ItemStackRequest>
	 */
	public array $requests;

	/**
	 * @generate-create-func
	 * @param ItemStackRequest[] $requests
	 * @phpstan-param list<ItemStackRequest> $requests
	 */
	public static function create(array $requests) : self{
		$result = new self;
		$result->requests = $requests;
		return $result;
	}

	/**
	 * @return ItemStackRequest[]
	 * @phpstan-return list<ItemStackRequest>
	 */
	public function getRequests() : array{ return $this->requests; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleItemStackRequest($this);
	}
}
