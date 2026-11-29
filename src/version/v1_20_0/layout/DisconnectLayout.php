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
use pocketmine\network\mcpe\protocol\DisconnectPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<DisconnectPacket>
 */
#[DescribesPacket(DisconnectPacket::class, id: DisconnectPacket::NETWORK_ID)]
class DisconnectLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		if($this->describeType($d, $p) === 0){
			$this->describeMessages($d, $p);
		}
	}

	protected function describeType(PacketDescriber $d, DisconnectPacket $p) : int{
		return $d->bool(self::hasNoMessage($p)) ? 1 : 0;
	}

	protected function describeMessages(PacketDescriber $d, DisconnectPacket $p) : void{
		$p->message = $d->string($p->message ?? '');
	}

	protected static function hasNoMessage(DisconnectPacket $p) : bool{
		return $p->message === null && $p->filteredMessage === null;
	}
}
