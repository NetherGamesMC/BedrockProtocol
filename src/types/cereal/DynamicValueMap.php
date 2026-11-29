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

namespace pocketmine\network\mcpe\protocol\types\cereal;

use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;

final class DynamicValueMap extends DynamicValue{
	use GetTypeIdFromConstTrait;

	public const ID = DynamicValueType::MAP;

	/**
	 * @param (DynamicValue|null)[] $value
	 * @phpstan-param array<string, DynamicValue|null> $value
	 */
	public function __construct(
		private array $value
	){}

	/**
	 * @return (DynamicValue|null)[]
	 * @phpstan-return array<string, DynamicValue|null>
	 */
	public function getValue() : array{ return $this->value; }
}
