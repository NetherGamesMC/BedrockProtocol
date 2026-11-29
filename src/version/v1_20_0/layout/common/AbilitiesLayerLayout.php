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
use pocketmine\network\mcpe\protocol\types\AbilitiesLayer;

/**
 * @phpstan-extends TypeLayout<AbilitiesLayer>
 */
class AbilitiesLayerLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : AbilitiesLayer{
		$layerId = $d->unsignedShortLE($source->getLayerId());
		[$set, $values] = self::boolAbilityMasks($source);
		$set |= ($source->getFlySpeed() !== null ? 1 << AbilitiesLayer::ABILITY_FLY_SPEED : 0) | ($source->getWalkSpeed() !== null ? 1 << AbilitiesLayer::ABILITY_WALK_SPEED : 0);
		$set = $d->unsignedIntLE($set);
		$values = $d->unsignedIntLE($values);
		$flySpeed = self::describeSpeed($d, $source->getFlySpeed(), $set, AbilitiesLayer::ABILITY_FLY_SPEED);
		$walkSpeed = self::describeSpeed($d, $source->getWalkSpeed(), $set, AbilitiesLayer::ABILITY_WALK_SPEED);

		return new AbilitiesLayer($layerId, self::boolAbilities($set, $values), $flySpeed, 0.0, $walkSpeed);
	}

	/**
	 * @return int[]
	 * @phpstan-return array{int, int}
	 */
	protected static function boolAbilityMasks(AbilitiesLayer $layer) : array{
		$set = 0;
		$values = 0;
		foreach($layer->getBoolAbilities() as $ability => $value){
			$set |= 1 << $ability;
			$values |= $value ? 1 << $ability : 0;
		}
		return [$set, $values];
	}

	/**
	 * @phpstan-return array<AbilitiesLayer::ABILITY_*, bool>
	 */
	protected static function boolAbilities(int $set, int $values) : array{
		$abilities = [];
		for($i = 0; $i < AbilitiesLayer::NUMBER_OF_ABILITIES; $i++){
			if($i === AbilitiesLayer::ABILITY_FLY_SPEED || $i === AbilitiesLayer::ABILITY_WALK_SPEED){
				continue;
			}
			if(($set & (1 << $i)) !== 0){
				$abilities[$i] = ($values & (1 << $i)) !== 0;
			}
		}
		return $abilities;
	}

	protected static function describeSpeed(PacketDescriber $d, ?float $speed, int $set, int $ability) : ?float{
		$value = $d->floatLE($speed ?? 0.0);
		if(($set & (1 << $ability)) === 0){
			if($value !== 0.0){
				throw new InvalidPacketDataException("The speed of ability $ability should be zero if the layer does not set it");
			}
			return null;
		}
		return $value;
	}

	protected function createBlank() : AbilitiesLayer{
		return new AbilitiesLayer(0, [], null, null, null);
	}
}
