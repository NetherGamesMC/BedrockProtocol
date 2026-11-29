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

use pocketmine\network\mcpe\protocol\ClientCacheBlobStatusPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use function count;

/**
 * @phpstan-extends PacketLayout<ClientCacheBlobStatusPacket>
 */
#[DescribesPacket(ClientCacheBlobStatusPacket::class, id: ClientCacheBlobStatusPacket::NETWORK_ID)]
class ClientCacheBlobStatusLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$missCount = $d->unsignedVarInt(count($p->missHashes));
		$hitCount = $d->unsignedVarInt(count($p->hitHashes));
		$p->missHashes = $this->describeHashes($d, $p->missHashes, $missCount);
		$p->hitHashes = $this->describeHashes($d, $p->hitHashes, $hitCount);
	}

	/**
	 * @param int[] $hashes
	 * @phpstan-param list<int> $hashes
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	protected function describeHashes(PacketDescriber $d, array $hashes, int $count) : array{
		$result = [];
		for($i = 0; $i < $count; ++$i){
			$result[] = $d->unsignedLongLE($hashes[$i] ?? null);
		}
		return $result;
	}
}
