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

namespace pocketmine\network\mcpe\protocol\layout\negotiation;

use pocketmine\network\mcpe\protocol\layout\Protocol;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\RequestNetworkSettingsPacket;

final class RequestNetworkSettingsNegotiation implements Negotiation{

	public function probe(string $frame, Protocol $protocol) : ?Offer{
		try{
			$packet = $protocol->decode($frame, null, true);
		}catch(PacketDecodeException){
			return null;
		}
		return $packet instanceof RequestNetworkSettingsPacket ? new Offer($this, $packet->protocolVersion, $packet) : null;
	}

	public function answersWithNetworkSettings() : bool{
		return true;
	}
}
