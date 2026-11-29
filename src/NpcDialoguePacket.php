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

#[DescribedFields]
class NpcDialoguePacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::NPC_DIALOGUE_PACKET;

	public const ACTION_OPEN = 0;
	public const ACTION_CLOSE = 1;

	public int $npcActorUniqueId;
	public int $actionType;
	public string $dialogue;
	public string $sceneName;
	public string $npcName;
	public string $actionJson;

	/**
	 * @generate-create-func
	 */
	public static function create(int $npcActorUniqueId, int $actionType, string $dialogue, string $sceneName, string $npcName, string $actionJson) : self{
		$result = new self;
		$result->npcActorUniqueId = $npcActorUniqueId;
		$result->actionType = $actionType;
		$result->dialogue = $dialogue;
		$result->sceneName = $sceneName;
		$result->npcName = $npcName;
		$result->actionJson = $actionJson;
		return $result;
	}

	public function getNpcActorUniqueId() : int{ return $this->npcActorUniqueId; }

	public function getActionType() : int{ return $this->actionType; }

	public function getDialogue() : string{ return $this->dialogue; }

	public function getSceneName() : string{ return $this->sceneName; }

	public function getNpcName() : string{ return $this->npcName; }

	public function getActionJson() : string{ return $this->actionJson; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleNpcDialogue($this);
	}
}
