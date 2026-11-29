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
use pocketmine\network\mcpe\protocol\types\ControlScheme;

#[DescribedFields]
class ClientboundControlSchemeSetPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_CONTROL_SCHEME_SET_PACKET;

	public ControlScheme $scheme;

	/**
	 * @generate-create-func
	 */
	public static function create(ControlScheme $scheme) : self{
		$result = new self;
		$result->scheme = $scheme;
		return $result;
	}

	public function getScheme() : ControlScheme{ return $this->scheme; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundControlSchemeSet($this);
	}
}
