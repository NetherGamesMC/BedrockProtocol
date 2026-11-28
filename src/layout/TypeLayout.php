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

namespace pocketmine\network\mcpe\protocol\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;

/**
 * @phpstan-template T of object
 */
abstract class TypeLayout{

	/** @phpstan-var T|null */
	private ?object $blank = null;

	/**
	 * @phpstan-param T $source
	 * @phpstan-return T
	 */
	abstract public function describe(PacketDescriber $d, object $source) : object;

	/** @phpstan-return T */
	abstract protected function createBlank() : object;

	/**
	 * @phpstan-return T
	 */
	public function blank() : object{
		return $this->blank ??= $this->createBlank();
	}
}
