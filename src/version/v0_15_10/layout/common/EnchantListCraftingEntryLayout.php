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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\recipe\EnchantListCraftingEntry;
use pocketmine\network\mcpe\protocol\types\recipe\EnchantListOption;

/**
 * @phpstan-extends TypeLayout<EnchantListCraftingEntry>
 */
final class EnchantListCraftingEntryLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : EnchantListCraftingEntry{
		return new EnchantListCraftingEntry($d->list($source->options, self::describeOption(...), self::describeCount(...), 255, 7));
	}

	protected function createBlank() : EnchantListCraftingEntry{
		return new EnchantListCraftingEntry([]);
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedByte($count);
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	/**
	 * @param int[]|null $enchantment
	 * @phpstan-param array{int, int}|null $enchantment
	 * @return int[]
	 * @phpstan-return array{int, int}
	 */
	private static function describeEnchantment(PacketDescriber $d, ?array $enchantment) : array{
		return [$d->signedIntBE($enchantment[0] ?? null), $d->signedIntBE($enchantment[1] ?? null)];
	}

	private static function describeOption(PacketDescriber $d, ?EnchantListOption $option) : EnchantListOption{
		$cost = $d->signedIntBE($option?->cost);
		$enchantments = $d->list($option?->enchantments, self::describeEnchantment(...), self::describeCount(...), 255, 8);
		return new EnchantListOption($cost, $enchantments, $d->string($option?->name, self::describeLength(...)));
	}
}
