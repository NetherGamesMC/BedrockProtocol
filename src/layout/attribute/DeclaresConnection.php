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

use pocketmine\network\mcpe\protocol\layout\connection\BatchEnvelope;
use pocketmine\network\mcpe\protocol\layout\connection\CipherSuite;
use pocketmine\network\mcpe\protocol\layout\connection\CompressionFormat;
use pocketmine\network\mcpe\protocol\layout\connection\ConnectionFormat;
use pocketmine\network\mcpe\protocol\layout\connection\HandshakeFormat;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class DeclaresConnection{

	public function __construct(
		public readonly BatchEnvelope $envelope,
		public readonly CompressionFormat $compression,
		public readonly CipherSuite $cipher,
		public readonly HandshakeFormat $handshake
	){}

	public function toFormat() : ConnectionFormat{
		return new ConnectionFormat($this->envelope, $this->compression, $this->cipher, $this->handshake);
	}
}
