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
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategory;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPreset;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPresetsPacketOperation;

#[DescribedFields]
class CameraAimAssistPresetsPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CAMERA_AIM_ASSIST_PRESETS_PACKET;

	/**
	 * @var CameraAimAssistCategory[]
	 * @phpstan-var list<CameraAimAssistCategory>
	 */
	public array $categories;
	/**
	 * @var CameraAimAssistPreset[]
	 * @phpstan-var list<CameraAimAssistPreset>
	 */
	public array $presets;
	public int $operation = CameraAimAssistPresetsPacketOperation::SET;

	/**
	 * @generate-create-func
	 * @param CameraAimAssistCategory[] $categories
	 * @param CameraAimAssistPreset[]   $presets
	 * @phpstan-param list<CameraAimAssistCategory> $categories
	 * @phpstan-param list<CameraAimAssistPreset> $presets
	 */
	public static function create(array $categories, array $presets, int $operation) : self{
		$result = new self;
		$result->categories = $categories;
		$result->presets = $presets;
		$result->operation = $operation;
		return $result;
	}

	/**
	 * @return CameraAimAssistCategory[]
	 * @phpstan-return list<CameraAimAssistCategory>
	 */
	public function getCategories() : array{ return $this->categories; }

	/**
	 * @return CameraAimAssistPreset[]
	 * @phpstan-return list<CameraAimAssistPreset>
	 */
	public function getPresets() : array{ return $this->presets; }

	public function getOperation() : int{ return $this->operation; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCameraAimAssistPresets($this);
	}
}
