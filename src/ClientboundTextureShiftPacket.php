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
use pocketmine\network\mcpe\protocol\types\TextureShiftAction;

#[DescribedFields]
class ClientboundTextureShiftPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_TEXTURE_SHIFT_PACKET;

	public TextureShiftAction $actionId;
	public string $collectionName;
	public string $fromStep;
	public string $toStep;
	/**
	 * @var string[]
	 * @phpstan-var list<string>
	 */
	public array $allSteps;
	public int $currentLengthTicks;
	public int $totalLengthTicks;
	public bool $enabled;

	/**
	 * @generate-create-func
	 * @param string[] $allSteps
	 * @phpstan-param list<string> $allSteps
	 */
	public static function create(
		TextureShiftAction $actionId,
		string $collectionName,
		string $fromStep,
		string $toStep,
		array $allSteps,
		int $currentLengthTicks,
		int $totalLengthTicks,
		bool $enabled,
	) : self{
		$result = new self;
		$result->actionId = $actionId;
		$result->collectionName = $collectionName;
		$result->fromStep = $fromStep;
		$result->toStep = $toStep;
		$result->allSteps = $allSteps;
		$result->currentLengthTicks = $currentLengthTicks;
		$result->totalLengthTicks = $totalLengthTicks;
		$result->enabled = $enabled;
		return $result;
	}

	public function getActionId() : TextureShiftAction{ return $this->actionId; }

	public function getCollectionName() : string{ return $this->collectionName; }

	public function getFromStep() : string{ return $this->fromStep; }

	public function getToStep() : string{ return $this->toStep; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getAllSteps() : array{ return $this->allSteps; }

	public function getCurrentLengthTicks() : int{ return $this->currentLengthTicks; }

	public function getTotalLengthTicks() : int{ return $this->totalLengthTicks; }

	public function isEnabled() : bool{ return $this->enabled; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundTextureShift($this);
	}
}
