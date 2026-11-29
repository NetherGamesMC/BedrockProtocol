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
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\RequestAbilityPacket;
use function is_bool;
use function is_float;

/**
 * @phpstan-extends PacketLayout<RequestAbilityPacket>
 */
#[DescribesPacket(RequestAbilityPacket::class, id: RequestAbilityPacket::NETWORK_ID)]
class RequestAbilityLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->abilityId = $d->signedVarInt($p->abilityId ?? null);
		$p->abilityValue = $this->describeAbilityValue($d, $p->abilityValue ?? null);
	}

	/**
	 * @throws PacketDecodeException
	 */
	protected function describeAbilityValue(PacketDescriber $d, bool|float|null $value) : bool|float{
		$type = $d->unsignedByte(match(true){
			is_bool($value) => RequestAbilityPacket::VALUE_TYPE_BOOL,
			is_float($value) => RequestAbilityPacket::VALUE_TYPE_FLOAT,
			default => null
		});
		$bool = $d->bool(is_bool($value) ? $value : false);
		$float = $d->floatLE(is_float($value) ? $value : 0.0);

		return match($type){
			RequestAbilityPacket::VALUE_TYPE_BOOL => $bool,
			RequestAbilityPacket::VALUE_TYPE_FLOAT => $float,
			default => throw new PacketDecodeException("Unknown ability value type $type")
		};
	}
}
