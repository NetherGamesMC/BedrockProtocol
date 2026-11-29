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
use pocketmine\network\mcpe\protocol\types\BoolGameRule;
use pocketmine\network\mcpe\protocol\types\FloatGameRule;
use pocketmine\network\mcpe\protocol\types\GameRule;
use pocketmine\network\mcpe\protocol\types\GameRuleType;
use pocketmine\network\mcpe\protocol\types\IntGameRule;

/**
 * @phpstan-extends TypeLayout<GameRule>
 */
class GameRuleLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : GameRule{
		$isPlayerModifiable = $d->bool($source->isPlayerModifiable());
		$type = $d->unsignedVarInt($source->getTypeId());
		return match($type){
			GameRuleType::BOOL => new BoolGameRule($d->bool($source instanceof BoolGameRule ? $source->getValue() : null), $isPlayerModifiable),
			GameRuleType::INT => new IntGameRule($this->describeInt($d, $source instanceof IntGameRule ? $source->getValue() : null), $isPlayerModifiable),
			GameRuleType::FLOAT => new FloatGameRule($d->floatLE($source instanceof FloatGameRule ? $source->getValue() : null), $isPlayerModifiable),
			default => throw new InvalidPacketDataException("Unknown gamerule type $type"),
		};
	}

	protected function describeInt(PacketDescriber $d, ?int $value) : int{
		return $d->unsignedVarInt($value);
	}

	protected function createBlank() : GameRule{
		return new BoolGameRule(false, false);
	}
}
