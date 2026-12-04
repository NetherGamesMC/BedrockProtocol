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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\WhiskerScopeDataSummary;

/**
 * @phpstan-extends TypeLayout<WhiskerScopeDataSummary>
 */
class WhiskerScopeDataSummaryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : WhiskerScopeDataSummary{
		$label = $d->string($source->getLabel());
		$indentation = $d->string($source->getIndentation());
		$totalHighCostNS = $d->unsignedLongLE($source->getTotalHighCostNS());
		$totalMidCostNS = $d->unsignedLongLE($source->getTotalMidCostNS());
		$totalLowCostNS = $d->unsignedLongLE($source->getTotalLowCostNS());

		return new WhiskerScopeDataSummary($label, $indentation, $totalHighCostNS, $totalMidCostNS, $totalLowCostNS);
	}

	protected function createBlank() : WhiskerScopeDataSummary{
		return new WhiskerScopeDataSummary('', '', 0, 0, 0);
	}
}
