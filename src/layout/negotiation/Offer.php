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

namespace pocketmine\network\mcpe\protocol\layout\negotiation;

use pocketmine\network\mcpe\protocol\Packet;

final class Offer{

	public function __construct(
		public readonly Negotiation $via,
		public readonly int $network,
		public readonly Packet $first,
		public readonly ?string $gameVersion = null
	){}
}
