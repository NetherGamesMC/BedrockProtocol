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
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;

/**
 * @phpstan-extends TypeLayout<SkinImage>
 */
class SkinImageLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : SkinImage{
		$width = $d->unsignedIntLE($source->getWidth());
		$height = $d->unsignedIntLE($source->getHeight());
		$data = $d->string($source->getData());

		return new SkinImage($height, $width, $data);
	}

	protected function createBlank() : SkinImage{
		return new SkinImage(0, 0, '');
	}
}
