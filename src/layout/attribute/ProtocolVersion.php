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

namespace pocketmine\network\mcpe\protocol\layout\attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class ProtocolVersion{

	/**
	 * @phpstan-param class-string|null $extends
	 */
	public function __construct(
		public readonly string $key,
		public readonly int $network,
		public readonly string $game,
		public readonly ?string $extends = null,
		public readonly ?int $legacyAlias = null
	){}
}
