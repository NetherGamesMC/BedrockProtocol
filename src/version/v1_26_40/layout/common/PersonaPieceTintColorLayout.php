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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\color\Color;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\skin\PersonaPieceTintColor;
use pocketmine\network\mcpe\protocol\types\skin\PersonaSkinPieceType;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\PersonaPieceTintColorLayout as Root;

/**
 * @phpstan-extends TypeLayout<PersonaPieceTintColor>
 */
#[OverridesLayout(Root::class)]
class PersonaPieceTintColorLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PersonaPieceTintColor{
		$pieceType = PersonaSkinPieceType::fromPacket($d->string($source->getPieceType()->value));
		$colors = $source->getColors();

		return new PersonaPieceTintColor($pieceType, [
			$d->color($colors[0]),
			$d->color($colors[1]),
			$d->color($colors[2]),
			$d->color($colors[3]),
		]);
	}

	protected function createBlank() : PersonaPieceTintColor{
		return new PersonaPieceTintColor(PersonaSkinPieceType::UNKNOWN, [new Color(0, 0, 0, 0), new Color(0, 0, 0, 0), new Color(0, 0, 0, 0), new Color(0, 0, 0, 0)]);
	}
}
