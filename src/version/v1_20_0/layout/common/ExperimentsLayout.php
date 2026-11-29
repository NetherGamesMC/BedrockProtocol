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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\Experiments;

/**
 * @phpstan-extends TypeLayout<Experiments>
 */
class ExperimentsLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : Experiments{
		$wireEntries = [];
		foreach($source->getExperiments() as $name => $enabled){
			$wireEntries[] = [(string) $name, $enabled];
		}
		$entries = $d->list(
			$wireEntries,
			static fn(PacketDescriber $d, ?array $entry) : array => [$d->string($entry[0] ?? null), $d->bool($entry[1] ?? null)],
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			PHP_INT_MAX,
			2
		);
		$hasPreviouslyUsedExperiments = $d->bool($source->hasPreviouslyUsedExperiments());

		/** @phpstan-var array<string, bool> $experiments */
		$experiments = [];
		foreach($entries as [$name, $enabled]){
			if(isset($experiments[$name])){
				throw new InvalidPacketDataException("Duplicate experiment name $name");
			}
			$experiments[$name] = $enabled;
		}
		return new Experiments($experiments, $hasPreviouslyUsedExperiments);
	}

	protected function createBlank() : Experiments{
		return new Experiments([], false);
	}
}
