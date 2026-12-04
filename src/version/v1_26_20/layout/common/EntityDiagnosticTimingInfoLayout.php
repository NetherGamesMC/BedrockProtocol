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

namespace pocketmine\network\mcpe\protocol\version\v1_26_20\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\EntityDiagnosticTimingInfo;

/**
 * @phpstan-extends TypeLayout<EntityDiagnosticTimingInfo>
 */
class EntityDiagnosticTimingInfoLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : EntityDiagnosticTimingInfo{
		$displayName = $d->string($source->getDisplayName());
		$entity = $d->string($source->getEntity());
		$timeInNS = $d->unsignedLongLE($source->getTimeInNS());
		$percentOfTotal = $d->unsignedByte($source->getPercentOfTotal());

		return new EntityDiagnosticTimingInfo($displayName, $entity, $timeInNS, $percentOfTotal);
	}

	protected function createBlank() : EntityDiagnosticTimingInfo{
		return new EntityDiagnosticTimingInfo('', '', 0, 0);
	}
}
