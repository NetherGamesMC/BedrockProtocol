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

final class DynamicValueList extends DynamicValue{
	use GetTypeIdFromConstTrait;

	public const ID = DynamicValueType::LIST;

	/**
	 * @param (DynamicValue|null)[] $values
	 * @phpstan-param list<DynamicValue|null> $values
	 */
	public function __construct(
		private array $values
	){}

	/**
	 * @return (DynamicValue|null)[]
	 * @phpstan-return list<DynamicValue|null>
	 */
	public function getValues() : array{
		return $this->values;
	}
}
