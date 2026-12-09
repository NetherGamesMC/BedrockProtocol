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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\chat\ChatFormatting;
use pocketmine\network\mcpe\protocol\types\chat\SignedChat;
use function mb_strlen;

class ChatPacket extends DataPacket implements ClientboundPacket, ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::CHAT_PACKET;

	private const MAX_ROOM_ID_LENGTH = 128;

	private SignedChat $signedChat;
	private ?string $roomId;
	private ?ChatFormatting $formatting;

	/**
	 * @generate-create-func
	 */
	public static function create(SignedChat $signedChat, ?string $roomId, ?ChatFormatting $formatting) : self{
		$result = new self;
		$result->signedChat = $signedChat;
		$result->roomId = $roomId;
		$result->formatting = $formatting;
		return $result;
	}

	public function getSignedChat() : SignedChat{ return $this->signedChat; }

	public function getRoomId() : ?string{ return $this->roomId; }

	public function getFormatting() : ?ChatFormatting{ return $this->formatting; }

	/**
	 * @throws PacketDecodeException
	 */
	private static function readRoomId(ByteBufferReader $in) : string{
		$roomId = CommonTypes::getString($in);
		if(mb_strlen($roomId, 'UTF-8') > self::MAX_ROOM_ID_LENGTH){
			throw new PacketDecodeException("Room ID exceeds the maximum length of " . self::MAX_ROOM_ID_LENGTH);
		}
		return $roomId;
	}

	private static function writeRoomId(ByteBufferWriter $out, string $roomId) : void{
		if(mb_strlen($roomId, 'UTF-8') > self::MAX_ROOM_ID_LENGTH){
			throw new \InvalidArgumentException("Room ID exceeds the maximum length of " . self::MAX_ROOM_ID_LENGTH);
		}
		CommonTypes::putString($out, $roomId);
	}

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->signedChat = SignedChat::read($in);
		$this->roomId = CommonTypes::readOptional($in, self::readRoomId(...));
		$this->formatting = CommonTypes::readOptional($in, ChatFormatting::read(...));
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		$this->signedChat->write($out);
		CommonTypes::writeOptional($out, $this->roomId, self::writeRoomId(...));
		CommonTypes::writeOptional($out, $this->formatting, fn(ByteBufferWriter $out, ChatFormatting $v) => $v->write($out));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleChat($this);
	}
}
