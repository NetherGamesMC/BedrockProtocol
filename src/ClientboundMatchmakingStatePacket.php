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
use pocketmine\network\mcpe\protocol\types\MatchmakingState;
use pocketmine\network\mcpe\protocol\types\MatchmakingStateOptions;

#[DescribedFields]
class ClientboundMatchmakingStatePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_MATCHMAKING_STATE_PACKET;

	public MatchmakingState $state;
	public string $destinationName;
	public ?MatchmakingStateOptions $options;

	/**
	 * @generate-create-func
	 */
	public static function create(MatchmakingState $state, string $destinationName, ?MatchmakingStateOptions $options) : self{
		$result = new self;
		$result->state = $state;
		$result->destinationName = $destinationName;
		$result->options = $options;
		return $result;
	}

	public function getState() : MatchmakingState{
		return $this->state;
	}

	public function getDestinationName() : string{
		return $this->destinationName;
	}

	public function getOptions() : ?MatchmakingStateOptions{
		return $this->options;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundMatchmakingState($this);
	}
}
