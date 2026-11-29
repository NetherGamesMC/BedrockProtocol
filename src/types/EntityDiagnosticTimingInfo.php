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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\ProtocolInfo;

final class EntityDiagnosticTimingInfo{

	public function __construct(
		private string $displayName,
		private string $entity,
		private int $timeInNS,
		private int $percentOfTotal,
		/** >= ProtocolInfo::PROTOCOL_1_26_50 (optional since ProtocolInfo::PROTOCOL_1_26_60) */
		private ?Vector3 $position = null,
		/** >= ProtocolInfo::PROTOCOL_1_26_50 (optional since ProtocolInfo::PROTOCOL_1_26_60) */
		private ?string $dimension = null,
	){}

	public function getDisplayName() : string{ return $this->displayName; }

	public function getEntity() : string{ return $this->entity; }

	public function getTimeInNS() : int{ return $this->timeInNS; }

	public function getPercentOfTotal() : int{ return $this->percentOfTotal; }

	public function getPosition() : ?Vector3{ return $this->position; }

	public function getDimension() : ?string{ return $this->dimension; }
}
