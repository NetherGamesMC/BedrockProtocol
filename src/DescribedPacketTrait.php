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

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\layout\ProtocolRegistry;

/**
 * @phpstan-require-extends DataPacket
 */
trait DescribedPacketTrait{

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		ProtocolRegistry::getInstance()->forNumber($protocolId)->readBody($this, $in);
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		ProtocolRegistry::getInstance()->forNumber($protocolId)->writeBody($this, $out);
	}
}
