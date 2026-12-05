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

namespace pocketmine\network\mcpe\protocol\types\inventory;

final class WindowIdMapping{
	public const RESERVED = 1;
	public const REPLACEMENT = ContainerIds::LAST;

	private function __construct(){
		//NOOP
	}

	public static function toWire(int $windowId) : int{
		return $windowId === self::RESERVED ? self::REPLACEMENT : $windowId;
	}

	public static function fromWire(int $windowId) : int{
		return $windowId === self::REPLACEMENT ? self::RESERVED : $windowId;
	}
}
