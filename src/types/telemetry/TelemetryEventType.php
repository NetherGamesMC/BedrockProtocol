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

namespace pocketmine\network\mcpe\protocol\types\telemetry;

final class TelemetryEventType{

	private function __construct(){
		//NOOP
	}

	public const ACHIEVEMENT_AWARDED = 0;
	public const ENTITY_INTERACT = 1;
	public const PORTAL_BUILT = 2;
	public const PORTAL_USED = 3;
	public const MOB_KILLED = 4;
	public const CAULDRON_USED = 5;

	public static function isKnown(int $type) : bool{
		return $type >= self::ACHIEVEMENT_AWARDED && $type <= self::CAULDRON_USED;
	}
}
