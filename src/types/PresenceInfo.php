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

namespace pocketmine\network\mcpe\protocol\types;

use pocketmine\network\mcpe\protocol\ProtocolInfo;

/**
 * @see ServerPresenceInfoPacket&ServerJoinInformation
 */
final class PresenceInfo{
	/**
	 * @param string|null $richPresenceId  >= 1.26.30 (optional since 1.26.40; written as "" for 1.26.30 when null)
	 * @param string|null $experienceName  <= 1.26.30 only (removed in 1.26.40; required before 1.26.30)
	 * @param string|null $worldName       <= 1.26.30 only (removed in 1.26.40; required before 1.26.30)
	 */
	public function __construct(
		private ?string $richPresenceId,
		private ?string $experienceName = null,
		private ?string $worldName = null
	){}

	public function getRichPresenceId() : ?string{ return $this->richPresenceId; }

	/** <= ProtocolInfo::PROTOCOL_1_26_30 */
	public function getExperienceName() : ?string{ return $this->experienceName; }

	/** <= ProtocolInfo::PROTOCOL_1_26_30 */
	public function getWorldName() : ?string{ return $this->worldName; }
}
