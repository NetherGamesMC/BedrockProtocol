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
use pmmp\encoding\VarInt;

final class PacketHeader{

	public const ID_MASK = 0x3ff;
	public const SUBCLIENT_ID_MASK = 0x03;
	public const SENDER_SUBCLIENT_ID_SHIFT = 10;
	public const RECIPIENT_SUBCLIENT_ID_SHIFT = 12;

	private function __construct(){
		//NOOP
	}

	public static function pack(int $id, int $senderSubId = 0, int $recipientSubId = 0) : int{
		return $id | ($senderSubId << self::SENDER_SUBCLIENT_ID_SHIFT) | ($recipientSubId << self::RECIPIENT_SUBCLIENT_ID_SHIFT);
	}

	public static function idOf(int $header) : int{
		return $header & self::ID_MASK;
	}

	public static function senderSubIdOf(int $header) : int{
		return ($header >> self::SENDER_SUBCLIENT_ID_SHIFT) & self::SUBCLIENT_ID_MASK;
	}

	public static function recipientSubIdOf(int $header) : int{
		return ($header >> self::RECIPIENT_SUBCLIENT_ID_SHIFT) & self::SUBCLIENT_ID_MASK;
	}

	public static function read(ByteBufferReader $in) : int{
		return VarInt::readUnsignedInt($in);
	}

	public static function write(ByteBufferWriter $out, int $id, int $senderSubId = 0, int $recipientSubId = 0) : void{
		VarInt::writeUnsignedInt($out, self::pack($id, $senderSubId, $recipientSubId));
	}
}
