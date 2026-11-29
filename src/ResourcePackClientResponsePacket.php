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
use pocketmine\network\mcpe\protocol\types\ResourcePackClientResponseStatus;

#[DescribedFields]
class ResourcePackClientResponsePacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::RESOURCE_PACK_CLIENT_RESPONSE_PACKET;

	/** @deprecated use {@link ResourcePackClientResponseStatus::REFUSED} */
	public const STATUS_REFUSED = ResourcePackClientResponseStatus::REFUSED;
	/** @deprecated use {@link ResourcePackClientResponseStatus::SEND_PACKS} */
	public const STATUS_SEND_PACKS = ResourcePackClientResponseStatus::SEND_PACKS;
	/** @deprecated use {@link ResourcePackClientResponseStatus::HAVE_ALL_PACKS} */
	public const STATUS_HAVE_ALL_PACKS = ResourcePackClientResponseStatus::HAVE_ALL_PACKS;
	/** @deprecated use {@link ResourcePackClientResponseStatus::COMPLETED} */
	public const STATUS_COMPLETED = ResourcePackClientResponseStatus::COMPLETED;

	/**
	 * >= 1.26.40 sends the status ordinal (REFUSED = 0 ... COMPLETED = 3). Protocols <= 1.26.30 used the same statuses
	 * shifted up by one (REFUSED = 1 ... COMPLETED = 4).
	 */
	public const LEGACY_STATUS_OFFSET = 1;

	public ResourcePackClientResponseStatus $status;
	/**
	 * @var string[]
	 * @phpstan-var list<string>
	 */
	public array $packIds = [];

	/**
	 * @generate-create-func
	 * @param string[] $packIds
	 * @phpstan-param list<string> $packIds
	 */
	public static function create(ResourcePackClientResponseStatus $status, array $packIds) : self{
		$result = new self;
		$result->status = $status;
		$result->packIds = $packIds;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleResourcePackClientResponse($this);
	}
}
