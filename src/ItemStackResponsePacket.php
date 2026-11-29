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
use pocketmine\network\mcpe\protocol\types\inventory\stackresponse\ItemStackResponse;

#[DescribedFields]
class ItemStackResponsePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::ITEM_STACK_RESPONSE_PACKET;

	/**
	 * @var ItemStackResponse[]
	 * @phpstan-var list<ItemStackResponse>
	 */
	public array $responses;

	/**
	 * @generate-create-func
	 * @param ItemStackResponse[] $responses
	 * @phpstan-param list<ItemStackResponse> $responses
	 */
	public static function create(array $responses) : self{
		$result = new self;
		$result->responses = $responses;
		return $result;
	}

	/**
	 * @return ItemStackResponse[]
	 * @phpstan-return list<ItemStackResponse>
	 */
	public function getResponses() : array{ return $this->responses; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleItemStackResponse($this);
	}
}
