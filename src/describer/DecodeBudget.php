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

namespace pocketmine\network\mcpe\protocol\describer;

use pocketmine\network\mcpe\protocol\PacketDecodeException;

final class DecodeBudget{

	public const DEFAULT = 1 << 20;

	public function __construct(
		private int $remaining = self::DEFAULT
	){}

	public function getRemaining() : int{ return $this->remaining; }

	/**
	 * @throws PacketDecodeException
	 */
	public function charge(int $cost) : void{
		if(($this->remaining -= $cost) < 0){
			throw new PacketDecodeException("Decode cost budget exceeded");
		}
	}
}
