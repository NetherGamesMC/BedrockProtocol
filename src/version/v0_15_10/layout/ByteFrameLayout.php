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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pmmp\encoding\BE;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pocketmine\network\mcpe\protocol\layout\FrameHeader;
use pocketmine\network\mcpe\protocol\layout\FrameLayout;
use pocketmine\network\mcpe\protocol\layout\negotiation\LoginNegotiation;
use pocketmine\network\mcpe\protocol\layout\negotiation\Negotiation;
use pocketmine\network\mcpe\protocol\PacketDecodeException;

final class ByteFrameLayout extends FrameLayout{

	public function readHeader(ByteBufferReader $in) : FrameHeader{
		try{
			return new FrameHeader(Byte::readUnsigned($in));
		}catch(DataDecodeException $e){
			throw PacketDecodeException::wrap($e, "Invalid packet header");
		}
	}

	public function writeHeader(ByteBufferWriter $out, FrameHeader $header) : void{
		if($header->id > 0xff){
			throw new \InvalidArgumentException("Packet id $header->id does not fit in a byte");
		}
		Byte::writeUnsigned($out, $header->id);
	}

	public function readLength(ByteBufferReader $in) : int{
		try{
			return BE::readUnsignedInt($in);
		}catch(DataDecodeException $e){
			throw PacketDecodeException::wrap($e, "Invalid batch length");
		}
	}

	public function writeLength(ByteBufferWriter $out, int $length) : void{
		BE::writeUnsignedInt($out, $length);
	}

	public function negotiation() : Negotiation{
		return new LoginNegotiation();
	}
}
