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

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;

/**
 * Sets the message shown on the death screen underneath "You died!"
 */
#[DescribedFields]
class DeathInfoPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::DEATH_INFO_PACKET;

	public string $messageTranslationKey;
	/**
	 * @var string[]
	 * @phpstan-var list<string>
	 */
	public array $messageParameters;

	/**
	 * @generate-create-func
	 * @param string[] $messageParameters
	 * @phpstan-param list<string> $messageParameters
	 */
	public static function create(string $messageTranslationKey, array $messageParameters) : self{
		$result = new self;
		$result->messageTranslationKey = $messageTranslationKey;
		$result->messageParameters = $messageParameters;
		return $result;
	}

	public function getMessageTranslationKey() : string{ return $this->messageTranslationKey; }

	/** @return string[] */
	public function getMessageParameters() : array{ return $this->messageParameters; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleDeathInfo($this);
	}
}
