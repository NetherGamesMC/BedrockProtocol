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
use pocketmine\network\mcpe\protocol\types\AgentActionType;

/**
 * Used by code builder, exact purpose unclear
 */
#[DescribedFields]
class AgentActionEventPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::AGENT_ACTION_EVENT_PACKET;

	public string $requestId;
	public AgentActionType $action;
	public string $responseJson;

	/**
	 * @generate-create-func
	 */
	public static function create(string $requestId, AgentActionType $action, string $responseJson) : self{
		$result = new self;
		$result->requestId = $requestId;
		$result->action = $action;
		$result->responseJson = $responseJson;
		return $result;
	}

	public function getRequestId() : string{ return $this->requestId; }

	public function getAction() : AgentActionType{ return $this->action; }

	public function getResponseJson() : string{ return $this->responseJson; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleAgentActionEvent($this);
	}
}
