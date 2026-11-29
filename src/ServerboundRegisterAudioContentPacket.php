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
use pocketmine\network\mcpe\protocol\types\sound\AudioContentRegistrationEntry;

#[DescribedFields]
final class ServerboundRegisterAudioContentPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_REGISTER_AUDIO_CONTENT_PACKET;

	/**
	 * @var AudioContentRegistrationEntry[]
	 * @phpstan-var list<AudioContentRegistrationEntry>
	 */
	public array $registrations;

	/**
	 * @generate-create-func
	 * @param AudioContentRegistrationEntry[] $registrations
	 * @phpstan-param list<AudioContentRegistrationEntry> $registrations
	 */
	public static function create(array $registrations) : self{
		$result = new self;
		$result->registrations = $registrations;
		return $result;
	}

	/**
	 * @return AudioContentRegistrationEntry[]
	 * @phpstan-return list<AudioContentRegistrationEntry>
	 */
	public function getRegistrations() : array{
		return $this->registrations;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleServerboundRegisterAudioContent($this);
	}
}
