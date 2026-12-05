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
use pocketmine\network\mcpe\protocol\RequestChunkRadiusPacket;

/**
 * @phpstan-extends PacketLayout<RequestChunkRadiusPacket>
 */
#[DescribesPacket(RequestChunkRadiusPacket::class, id: 0x3d)]
final class RequestChunkRadiusLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		[$p->radius, $p->maxRadius] = $d->mapped(
			isset($p->radius, $p->maxRadius) ? [$p->radius, $p->maxRadius] : null,
			self::describeRadius(...),
			self::decodeRadius(...),
			self::encodeRadius(...)
		);
	}

	private static function describeRadius(PacketDescriber $d, ?int $radius) : int{
		return $d->signedIntBE($radius);
	}

	/**
	 * @return int[]
	 * @phpstan-return array{int, int}
	 */
	private static function decodeRadius(int $radius) : array{
		return [$radius, $radius];
	}

	/**
	 * @param int[] $radii
	 * @phpstan-param array{int, int} $radii
	 */
	private static function encodeRadius(array $radii) : int{
		return $radii[0];
	}
}
