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

namespace pocketmine\network\mcpe\protocol\types\command\raw;

final class ChainedSubCommandRawData{

	/**
	 * @param ChainedSubCommandValueRawData[] $valueData
	 * @phpstan-param list<ChainedSubCommandValueRawData> $valueData
	 */
	public function __construct(
		private string $name,
		private array $valueData
	){}

	public function getName() : string{ return $this->name; }

	/**
	 * @return ChainedSubCommandValueRawData[]
	 * @phpstan-return list<ChainedSubCommandValueRawData>
	 */
	public function getValueData() : array{ return $this->valueData; }
}
