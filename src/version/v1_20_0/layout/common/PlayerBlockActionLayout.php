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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\PlayerAction;
use pocketmine\network\mcpe\protocol\types\PlayerBlockAction;

/**
 * @phpstan-extends TypeLayout<PlayerBlockAction>
 */
class PlayerBlockActionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : PlayerBlockAction{
		$actionType = $d->signedVarInt($source->getActionType());
		if(!PlayerBlockAction::isValidActionType($actionType)){
			throw new InvalidPacketDataException("Invalid action type for " . PlayerBlockAction::class);
		}
		if($actionType === PlayerAction::STOP_BREAK){
			return PlayerBlockAction::stopBreak();
		}
		$blockPosition = $d->blockPosition($source->getBlockPosition());
		$face = $d->signedVarInt($source->getFace());

		return new PlayerBlockAction($actionType, $blockPosition, $face);
	}

	protected function createBlank() : PlayerBlockAction{
		return PlayerBlockAction::stopBreak();
	}
}
