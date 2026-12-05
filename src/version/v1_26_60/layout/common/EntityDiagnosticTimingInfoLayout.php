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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\EntityDiagnosticTimingInfo;
use pocketmine\network\mcpe\protocol\version\v1_26_20\layout\common\EntityDiagnosticTimingInfoLayout as Root;

#[OverridesLayout(Root::class)]
class EntityDiagnosticTimingInfoLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : EntityDiagnosticTimingInfo{
		$displayName = $d->string($source->getDisplayName());
		$entity = $d->string($source->getEntity());
		$timeInNS = $d->unsignedLongLE($source->getTimeInNS());
		$percentOfTotal = $d->unsignedByte($source->getPercentOfTotal());
		$position = $d->optional($source->getPosition(), static fn(PacketDescriber $d, ?Vector3 $v) : Vector3 => $d->vector3($v));
		$dimension = $d->optional($source->getDimension(), static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));

		return new EntityDiagnosticTimingInfo($displayName, $entity, $timeInNS, $percentOfTotal, $position, $dimension);
	}
}
