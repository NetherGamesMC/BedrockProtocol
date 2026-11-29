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
use pocketmine\network\mcpe\protocol\types\camera\CameraPreset;

#[DescribedFields]
class CameraPresetsPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CAMERA_PRESETS_PACKET;

	/**
	 * @var CameraPreset[]
	 * @phpstan-var list<CameraPreset>
	 */
	public array $presets;

	/**
	 * @generate-create-func
	 * @param CameraPreset[] $presets
	 * @phpstan-param list<CameraPreset> $presets
	 */
	public static function create(array $presets) : self{
		$result = new self;
		$result->presets = $presets;
		return $result;
	}

	/**
	 * @return CameraPreset[]
	 * @phpstan-return list<CameraPreset>
	 */
	public function getPresets() : array{ return $this->presets; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCameraPresets($this);
	}
}
