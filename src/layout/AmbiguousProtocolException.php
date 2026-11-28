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

use function implode;

final class AmbiguousProtocolException extends \RuntimeException{

	/**
	 * @param string[] $candidates
	 * @phpstan-param list<string> $candidates
	 */
	public function __construct(
		public readonly int $network,
		public readonly array $candidates
	){
		parent::__construct("Network protocol $network is shared by " . implode(", ", $candidates));
	}
}
