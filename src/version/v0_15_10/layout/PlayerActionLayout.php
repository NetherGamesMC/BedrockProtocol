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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\PlayerAction;
use function array_search;

/**
 * @phpstan-extends PacketLayout<PlayerActionPacket>
 */
#[DescribesPacket(PlayerActionPacket::class, id: 0x20)]
final class PlayerActionLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->actorRuntimeId = $d->signedLongBE($p->actorRuntimeId ?? null);
		$p->action = $d->mapped($p->action ?? null, self::describeAction(...), self::decodeAction(...), self::encodeAction(...));
		[$p->blockPosition, $p->resultPosition] = $d->mapped(
			isset($p->blockPosition, $p->resultPosition) ? [$p->blockPosition, $p->resultPosition] : null,
			self::describePosition(...),
			self::decodePosition(...),
			self::encodePosition(...)
		);
		$p->face = $d->signedIntBE($p->face ?? null);
	}

	private const ACTIONS = [
		5 => PlayerActionPacket::PSEUDO_ACTION_RELEASE_ITEM,
		13 => PlayerAction::DIMENSION_CHANGE_ACK,
	];

	private static function describeAction(PacketDescriber $d, ?int $action) : int{
		return $d->signedIntBE($action);
	}

	private static function decodeAction(int $action) : int{
		return self::ACTIONS[$action] ?? $action;
	}

	private static function encodeAction(int $action) : int{
		$number = array_search($action, self::ACTIONS, true);
		return $number === false ? $action : $number;
	}

	private static function describePosition(PacketDescriber $d, ?BlockPosition $position) : BlockPosition{
		return $d->blockPositionBE($position);
	}

	/**
	 * @return BlockPosition[]
	 * @phpstan-return array{BlockPosition, BlockPosition}
	 */
	private static function decodePosition(BlockPosition $position) : array{
		return [$position, $position];
	}

	/**
	 * @param BlockPosition[] $positions
	 * @phpstan-param array{BlockPosition, BlockPosition} $positions
	 */
	private static function encodePosition(array $positions) : BlockPosition{
		return $positions[0];
	}
}
