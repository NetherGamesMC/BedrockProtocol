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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\layout\negotiation\Negotiation;
use pocketmine\network\mcpe\protocol\PacketDecodeException;

abstract class FrameLayout{

	/**
	 * @throws PacketDecodeException
	 */
	abstract public function readHeader(ByteBufferReader $in) : FrameHeader;

	abstract public function writeHeader(ByteBufferWriter $out, FrameHeader $header) : void;

	/**
	 * @throws PacketDecodeException
	 */
	abstract public function readLength(ByteBufferReader $in) : int;

	abstract public function writeLength(ByteBufferWriter $out, int $length) : void;

	abstract public function negotiation() : Negotiation;
}
