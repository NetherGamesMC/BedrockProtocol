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
 * @phpstan-extends TypeLayout<object>
 */
final class MissingLayout extends TypeLayout{

	/**
	 * @phpstan-return TypeLayout<covariant object>
	 */
	public static function create(string $name, string $protocol) : TypeLayout{
		return new self($name, $protocol);
	}

	private function __construct(
		private readonly string $name,
		private readonly string $protocol
	){}

	public function describe(PacketDescriber $d, object $source) : object{
		throw new \LogicException("The layout $this->name does not exist in protocol $this->protocol");
	}

	protected function createBlank() : object{
		throw new \LogicException("The layout $this->name does not exist in protocol $this->protocol");
	}
}
