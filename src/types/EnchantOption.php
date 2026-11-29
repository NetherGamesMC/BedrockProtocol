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

final class EnchantOption{
	/**
	 * @param Enchant[] $equipActivatedEnchantments
	 * @param Enchant[] $heldActivatedEnchantments
	 * @param Enchant[] $selfActivatedEnchantments
	 * @phpstan-param list<Enchant> $equipActivatedEnchantments
	 * @phpstan-param list<Enchant> $heldActivatedEnchantments
	 * @phpstan-param list<Enchant> $selfActivatedEnchantments
	 */
	public function __construct(
		private int $cost,
		private int $slotFlags,
		private array $equipActivatedEnchantments,
		private array $heldActivatedEnchantments,
		private array $selfActivatedEnchantments,
		private string $name,
		private int $optionId
	){}

	public function getCost() : int{ return $this->cost; }

	public function getSlotFlags() : int{ return $this->slotFlags; }

	/**
	 * @return Enchant[]
	 * @phpstan-return list<Enchant>
	 */
	public function getEquipActivatedEnchantments() : array{ return $this->equipActivatedEnchantments; }

	/**
	 * @return Enchant[]
	 * @phpstan-return list<Enchant>
	 */
	public function getHeldActivatedEnchantments() : array{ return $this->heldActivatedEnchantments; }

	/**
	 * @return Enchant[]
	 * @phpstan-return list<Enchant>
	 */
	public function getSelfActivatedEnchantments() : array{ return $this->selfActivatedEnchantments; }

	public function getName() : string{ return $this->name; }

	public function getOptionId() : int{ return $this->optionId; }
}
