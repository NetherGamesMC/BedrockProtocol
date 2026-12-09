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

namespace pocketmine\network\mcpe\protocol\types;

enum SCTPRecoveryProfile : int{
	use PacketIntEnumTrait;

	/**
	 * Vanilla behaviour (called "Default" in the spec). Waits longest before retrying lost data, which is the most stable
	 * option but can cause brief stalls when packets are lost.
	 */
	case CONSERVATIVE = 0;

	/**
	 * Retries lost data almost immediately. Minimizes stalls on packet loss, but may cause needless retransmissions on
	 * unstable connections.
	 */
	case FAST = 1;

	/**
	 * Retries lost data sooner than CONSERVATIVE while still tolerating connection jitter.
	 */
	case BALANCED = 2;
}
