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

namespace pocketmine\network\mcpe\protocol\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-template TPacket of Packet
 */
abstract class PacketLayout{

	/**
	 * @phpstan-param class-string<TPacket> $packetClass
	 */
	final public function __construct(
		public readonly int $id,
		public readonly string $packetClass
	){}

	/** @phpstan-return TPacket */
	final public function read(PacketDescriber $d) : Packet{
		$p = new ($this->packetClass)();
		$this->describe($d, $p);
		return $p;
	}

	final public function readInto(PacketDescriber $d, Packet $p) : void{
		if(!$p instanceof $this->packetClass){
			throw new \InvalidArgumentException("Layout " . static::class . " cannot describe " . $p::class);
		}
		$this->describe($d, $p);
	}

	final public function write(PacketDescriber $d, Packet $p) : void{
		if(!$p instanceof $this->packetClass){
			throw new \InvalidArgumentException("Layout " . static::class . " cannot describe " . $p::class);
		}
		$this->describe($d, clone $p);
	}

	/** @phpstan-param TPacket $p */
	abstract protected function describe(PacketDescriber $d, Packet $p) : void;
}
