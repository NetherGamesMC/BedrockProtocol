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

namespace pocketmine\network\mcpe\protocol\types\chat;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function mb_strlen;

final class SignedChat{
	private const MAX_KEY_ID_LENGTH = 128;
	private const MAX_SENDER_ID_LENGTH = 64;
	private const MAX_MESSAGE_ID_LENGTH = 64;
	private const MAX_SCAN_TEXT_LENGTH = 512;
	private const MAX_REDACTED_TEXT_LENGTH = 512;
	private const MAX_AUTHOR_NAME_LENGTH = 192;
	private const MAX_SIGNATURE_LENGTH = 256;

	public function __construct(
		private readonly string $keyId,
		private readonly string $senderId,
		private readonly string $messageId,
		private readonly string $scanText,
		private readonly string $redactedText,
		private readonly string $authorName,
		private readonly string $signature,
	){}

	public function getKeyId() : string{ return $this->keyId; }

	public function getSenderId() : string{ return $this->senderId; }

	public function getMessageId() : string{ return $this->messageId; }

	public function getScanText() : string{ return $this->scanText; }

	public function getRedactedText() : string{ return $this->redactedText; }

	public function getAuthorName() : string{ return $this->authorName; }

	public function getSignature() : string{ return $this->signature; }

	/**
	 * @throws PacketDecodeException
	 * @throws DataDecodeException
	 */
	private static function readString(ByteBufferReader $in, string $name, int $maxLength) : string{
		$string = CommonTypes::getString($in);
		if(mb_strlen($string, 'UTF-8') > $maxLength){
			throw new PacketDecodeException("$name exceeds the maximum length of $maxLength");
		}
		return $string;
	}

	private static function writeString(ByteBufferWriter $out, string $name, int $maxLength, string $string) : void{
		if(mb_strlen($string, 'UTF-8') > $maxLength){
			throw new \InvalidArgumentException("$name exceeds the maximum length of $maxLength");
		}
		CommonTypes::putString($out, $string);
	}

	public static function read(ByteBufferReader $in) : self{
		$keyId = self::readString($in, "Key ID", self::MAX_KEY_ID_LENGTH);
		$senderId = self::readString($in, "Sender ID", self::MAX_SENDER_ID_LENGTH);
		$messageId = self::readString($in, "Message ID", self::MAX_MESSAGE_ID_LENGTH);
		$scanText = self::readString($in, "Scan text", self::MAX_SCAN_TEXT_LENGTH);
		$redactedText = self::readString($in, "Redacted text", self::MAX_REDACTED_TEXT_LENGTH);
		$authorName = self::readString($in, "Author name", self::MAX_AUTHOR_NAME_LENGTH);
		$signature = self::readString($in, "Signature", self::MAX_SIGNATURE_LENGTH);

		return new self(
			$keyId,
			$senderId,
			$messageId,
			$scanText,
			$redactedText,
			$authorName,
			$signature,
		);
	}

	public function write(ByteBufferWriter $out) : void{
		self::writeString($out, "Key ID", self::MAX_KEY_ID_LENGTH, $this->keyId);
		self::writeString($out, "Sender ID", self::MAX_SENDER_ID_LENGTH, $this->senderId);
		self::writeString($out, "Message ID", self::MAX_MESSAGE_ID_LENGTH, $this->messageId);
		self::writeString($out, "Scan text", self::MAX_SCAN_TEXT_LENGTH, $this->scanText);
		self::writeString($out, "Redacted text", self::MAX_REDACTED_TEXT_LENGTH, $this->redactedText);
		self::writeString($out, "Author name", self::MAX_AUTHOR_NAME_LENGTH, $this->authorName);
		self::writeString($out, "Signature", self::MAX_SIGNATURE_LENGTH, $this->signature);
	}
}
