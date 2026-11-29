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
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\Enchant;
use pocketmine\network\mcpe\protocol\types\EnchantOption;

/**
 * @phpstan-extends TypeLayout<EnchantOption>
 */
class EnchantOptionLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : EnchantOption{
		$cost = $this->describeCost($d, $source->getCost());
		$slotFlags = $d->unsignedIntLE($source->getSlotFlags());
		$equipActivated = $this->describeEnchants($d, $source->getEquipActivatedEnchantments());
		$heldActivated = $this->describeEnchants($d, $source->getHeldActivatedEnchantments());
		$selfActivated = $this->describeEnchants($d, $source->getSelfActivatedEnchantments());
		$name = $d->string($source->getName());
		$optionId = $d->unsignedVarInt($source->getOptionId());

		return new EnchantOption($cost, $slotFlags, $equipActivated, $heldActivated, $selfActivated, $name, $optionId);
	}

	/**
	 * @param Enchant[] $enchants
	 * @phpstan-param list<Enchant> $enchants
	 * @return Enchant[]
	 * @phpstan-return list<Enchant>
	 */
	protected function describeEnchants(PacketDescriber $d, array $enchants) : array{
		return $d->list($enchants, static fn(PacketDescriber $d, ?Enchant $enchant) : Enchant => $d->object($enchant, $d->getLayouts()->enchant));
	}

	protected function describeCost(PacketDescriber $d, int $cost) : int{
		return $d->unsignedVarInt($cost);
	}

	protected function createBlank() : EnchantOption{
		return new EnchantOption(0, 0, [], [], [], '', 0);
	}
}
