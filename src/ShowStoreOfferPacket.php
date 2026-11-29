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
use pocketmine\network\mcpe\protocol\types\ShowStoreOfferRedirectType;
use Ramsey\Uuid\UuidInterface;

#[DescribedFields]
class ShowStoreOfferPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SHOW_STORE_OFFER_PACKET;

	public UuidInterface $offerId;
	public bool $showAll;
	public ShowStoreOfferRedirectType $redirectType;

	/**
	 * @generate-create-func
	 */
	public static function create(UuidInterface $offerId, bool $showAll, ShowStoreOfferRedirectType $redirectType) : self{
		$result = new self;
		$result->offerId = $offerId;
		$result->showAll = $showAll;
		$result->redirectType = $redirectType;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleShowStoreOffer($this);
	}
}
