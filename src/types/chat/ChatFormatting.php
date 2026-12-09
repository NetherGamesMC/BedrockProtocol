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

final class ChatFormatting{
	private const MAX_AFFIX_LENGTH = 64;

	public function __construct(
		public readonly ?string $namePrefix,
		public readonly ?string $namePostfix,
		public readonly ?string $messagePrefix,
		public readonly ?string $messagePostfix,
	){}

	/**
	 * @throws PacketDecodeException
	 * @throws DataDecodeException
	 */
	private static function readAffix(ByteBufferReader $in) : string{
		$affix = CommonTypes::getString($in);
		if(mb_strlen($affix, 'UTF-8') > self::MAX_AFFIX_LENGTH){
			throw new PacketDecodeException("Chat formatting affix exceeds the maximum length of " . self::MAX_AFFIX_LENGTH);
		}
		return $affix;
	}

	private static function writeAffix(ByteBufferWriter $out, string $affix) : void{
		if(mb_strlen($affix, 'UTF-8') > self::MAX_AFFIX_LENGTH){
			throw new \InvalidArgumentException("Chat formatting affix exceeds the maximum length of " . self::MAX_AFFIX_LENGTH);
		}
		CommonTypes::putString($out, $affix);
	}

	public static function read(ByteBufferReader $in) : self{
		$namePrefix = CommonTypes::readOptional($in, self::readAffix(...));
		$namePostfix = CommonTypes::readOptional($in, self::readAffix(...));
		$messagePrefix = CommonTypes::readOptional($in, self::readAffix(...));
		$messagePostfix = CommonTypes::readOptional($in, self::readAffix(...));

		return new self(
			$namePrefix,
			$namePostfix,
			$messagePrefix,
			$messagePostfix,
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::writeOptional($out, $this->namePrefix, self::writeAffix(...));
		CommonTypes::writeOptional($out, $this->namePostfix, self::writeAffix(...));
		CommonTypes::writeOptional($out, $this->messagePrefix, self::writeAffix(...));
		CommonTypes::writeOptional($out, $this->messagePostfix, self::writeAffix(...));
	}
}
