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
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\NetworkSettingsPacket;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\CompressionAlgorithm;

/**
 * @phpstan-extends PacketLayout<NetworkSettingsPacket>
 */
#[DescribesPacket(NetworkSettingsPacket::class, id: NetworkSettingsPacket::NETWORK_ID)]
class NetworkSettingsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->compressionThreshold = $d->unsignedShortLE($p->compressionThreshold ?? null);
		$p->compressionAlgorithm = CompressionAlgorithm::fromPacket($d->unsignedShortLE(($p->compressionAlgorithm ?? null)?->value));
		$p->enableClientThrottling = $d->bool($p->enableClientThrottling ?? null);
		$p->clientThrottleThreshold = $d->unsignedByte($p->clientThrottleThreshold ?? null);
		$p->clientThrottleScalar = $d->floatLE($p->clientThrottleScalar ?? null);
	}
}
