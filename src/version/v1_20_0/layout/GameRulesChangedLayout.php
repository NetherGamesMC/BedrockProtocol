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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\GameRulesChangedPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\GameRule;
use pocketmine\network\mcpe\protocol\types\NullGameRule;
use function array_filter;

/**
 * @phpstan-extends PacketLayout<GameRulesChangedPacket>
 */
#[DescribesPacket(GameRulesChangedPacket::class, id: GameRulesChangedPacket::NETWORK_ID)]
class GameRulesChangedLayout extends PacketLayout{
	/**
	 * @param GameRule[] $rules
	 * @phpstan-param array<string, GameRule> $rules
	 * @return GameRule[]
	 * @phpstan-return array<string, GameRule>
	 */
	private static function withoutNullRules(array $rules) : array{
		return array_filter($rules, static fn(GameRule $rule) : bool => !$rule instanceof NullGameRule);
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->gameRules = $d->map(self::withoutNullRules($p->gameRules), static fn(PacketDescriber $d, ?string $name) : string => $d->string($name), static fn(PacketDescriber $d, ?GameRule $rule) : GameRule => $d->object($rule, $d->getLayouts()->gameRule), null, PHP_INT_MAX, 3);
	}
}
