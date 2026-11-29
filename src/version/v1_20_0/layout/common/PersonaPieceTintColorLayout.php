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

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\skin\PersonaPieceTintColor;
use pocketmine\network\mcpe\protocol\types\skin\PersonaSkinPieceType;
use function array_pad;
use function array_slice;

/**
 * @phpstan-extends TypeLayout<PersonaPieceTintColor>
 */
class PersonaPieceTintColorLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PersonaPieceTintColor{
		$pieceType = $d->mapped(
			$source->getPieceType(),
			static fn(PacketDescriber $d, ?string $type) : string => $d->string($type),
			static fn(string $type) : PersonaSkinPieceType => PersonaSkinPieceType::tryFromJsonString($type) ?? PersonaSkinPieceType::UNKNOWN,
			static fn(PersonaSkinPieceType $type) : string => $type->toJsonString()
		);
		$colors = $d->list(
			$source->getColors(),
			static fn(PacketDescriber $d, ?Color $color) : Color => $d->object($color, $d->getLayouts()->legacyColorString),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			PHP_INT_MAX,
			1
		);
		/** @phpstan-var array{Color, Color, Color, Color} $colors */
		$colors = array_slice(array_pad($colors, PersonaPieceTintColor::EXPECTED_COLOR_COUNT, new Color(0, 0, 0, 0)), 0, PersonaPieceTintColor::EXPECTED_COLOR_COUNT);

		return new PersonaPieceTintColor($pieceType, $colors);
	}

	protected function createBlank() : PersonaPieceTintColor{
		return new PersonaPieceTintColor(PersonaSkinPieceType::UNKNOWN, [new Color(0, 0, 0, 0), new Color(0, 0, 0, 0), new Color(0, 0, 0, 0), new Color(0, 0, 0, 0)]);
	}
}
