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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\layout\FrameHeader;
use pocketmine\network\mcpe\protocol\layout\FrameLayout;
use pocketmine\network\mcpe\protocol\layout\negotiation\Negotiation;
use pocketmine\network\mcpe\protocol\layout\negotiation\RequestNetworkSettingsNegotiation;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\PacketHeader;

final class VarIntFrameLayout extends FrameLayout{

	public function readHeader(ByteBufferReader $in) : FrameHeader{
		try{
			$header = PacketHeader::read($in);
		}catch(DataDecodeException $e){
			throw PacketDecodeException::wrap($e, "Invalid packet header");
		}
		return new FrameHeader(PacketHeader::idOf($header), PacketHeader::senderSubIdOf($header), PacketHeader::recipientSubIdOf($header));
	}

	public function writeHeader(ByteBufferWriter $out, FrameHeader $header) : void{
		PacketHeader::write($out, $header->id, $header->senderSubId, $header->recipientSubId);
	}

	public function readLength(ByteBufferReader $in) : int{
		try{
			return VarInt::readUnsignedInt($in);
		}catch(DataDecodeException $e){
			throw PacketDecodeException::wrap($e, "Invalid batch length");
		}
	}

	public function writeLength(ByteBufferWriter $out, int $length) : void{
		VarInt::writeUnsignedInt($out, $length);
	}

	public function negotiation() : Negotiation{
		return new RequestNetworkSettingsNegotiation();
	}
}
