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

namespace pocketmine\network\mcpe\protocol\version\v1_20_10\layout;

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\CameraPresetsPacket;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\types\camera\CameraPreset;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\CameraPresetsLayout as Previous;

#[DescribesPacket(CameraPresetsPacket::class)]
class CameraPresetsLayout extends Previous{

	protected static function presetToNbt(CameraPreset $preset) : CompoundTag{
		$nbt = parent::presetToNbt($preset);

		$audioListenerType = $preset->getAudioListenerType();
		if($audioListenerType !== null){
			$nbt->setString("audio_listener_type", match($audioListenerType){
				CameraPreset::AUDIO_LISTENER_TYPE_CAMERA => "camera",
				CameraPreset::AUDIO_LISTENER_TYPE_PLAYER => "player",
				default => throw new InvalidPacketDataException("Invalid audio listener type: $audioListenerType"),
			});
		}
		$playerEffects = $preset->getPlayerEffects();
		if($playerEffects !== null){
			$nbt->setByte("player_effects", (int) $playerEffects);
		}

		return $nbt;
	}
}
