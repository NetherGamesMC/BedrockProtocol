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
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistActorPriorityData;

#[DescribedFields]
class CameraAimAssistActorPriorityPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CAMERA_AIM_ASSIST_ACTOR_PRIORITY_PACKET;

	/**
	 * @var CameraAimAssistActorPriorityData[]
	 * @phpstan-var list<CameraAimAssistActorPriorityData>
	 */
	public array $priorityData;

	/**
	 * @generate-create-func
	 * @param CameraAimAssistActorPriorityData[] $priorityData
	 * @phpstan-param list<CameraAimAssistActorPriorityData> $priorityData
	 */
	public static function create(array $priorityData) : self{
		$result = new self;
		$result->priorityData = $priorityData;
		return $result;
	}

	/**
	 * @return CameraAimAssistActorPriorityData[]
	 * @phpstan-return list<CameraAimAssistActorPriorityData>
	 */
	public function getPriorityData() : array{ return $this->priorityData; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCameraAimAssistActorPriority($this);
	}
}
