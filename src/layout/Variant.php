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
 * @phpstan-template-covariant T of object
 */
final class Variant{
	/**
	 * @phpstan-param class-string<T> $class
	 * @phpstan-param TypeLayout<covariant T> $layout
	 */
	public function __construct(
		public readonly int $id,
		public readonly string $class,
		public readonly TypeLayout $layout
	){}

	/**
	 * @phpstan-param object|null $value
	 * @phpstan-return T
	 */
	public function describe(PacketDescriber $d, ?object $value) : object{
		/** @phpstan-var TypeLayout<T> $layout the variants are subtypes of T */
		$layout = $this->layout;
		/** @phpstan-var T $source */
		$source = $value !== null && $value::class === $this->class ? $value : $layout->blank();
		return $layout->describe($d, $source);
	}
}
