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

namespace pocketmine\network\mcpe\protocol\version\v1_21_90\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\PlayerMovementSettings;
use pocketmine\network\mcpe\protocol\types\ServerAuthMovementMode;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\PlayerMovementSettingsLayout as Root;

#[OverridesLayout(Root::class)]
class PlayerMovementSettingsLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : PlayerMovementSettings{
		if($source->getMovementType() !== ServerAuthMovementMode::SERVER_AUTHORITATIVE_V3){
			throw new InvalidPacketDataException("Unsupported movement type: {$source->getMovementType()->name}");
		}
		$rewindHistorySize = $d->signedVarInt($source->getRewindHistorySize());
		$serverAuthoritativeBlockBreaking = $d->bool($source->isServerAuthoritativeBlockBreaking());

		return new PlayerMovementSettings(ServerAuthMovementMode::SERVER_AUTHORITATIVE_V3, $rewindHistorySize, $serverAuthoritativeBlockBreaking);
	}
}
