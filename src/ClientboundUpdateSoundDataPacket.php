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
use pocketmine\network\mcpe\protocol\types\sound\SoundDataEvent;

#[DescribedFields]
class ClientboundUpdateSoundDataPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_UPDATE_SOUND_DATA_PACKET;

	public int $serverSoundHandle;
	/** >= ProtocolInfo::PROTOCOL_1_26_40 */
	public ?SoundDataEvent $event = null;
	/**
	 * <= ProtocolInfo::PROTOCOL_1_26_30
	 * The 1.26.30 layout carried a single sound event string instead of the structured event above. There is no
	 * known mapping between the two, so each is only used for the protocols that have it.
	 */
	public string $soundEvent = "";

	/**
	 * @generate-create-func
	 */
	private static function internalCreate(int $serverSoundHandle, ?SoundDataEvent $event, string $soundEvent) : self{
		$result = new self;
		$result->serverSoundHandle = $serverSoundHandle;
		$result->event = $event;
		$result->soundEvent = $soundEvent;
		return $result;
	}

	/**
	 * @param string $soundEvent only used for protocols <= 1.26.30
	 */
	public static function create(int $serverSoundHandle, SoundDataEvent $event, string $soundEvent = "") : self{
		return self::internalCreate($serverSoundHandle, $event, $soundEvent);
	}

	/**
	 * Creates a packet using the 1.26.30 layout (a single sound event string). It cannot be encoded for
	 * protocols >= 1.26.40, which require a structured event.
	 */
	public static function createLegacy(int $serverSoundHandle, string $soundEvent) : self{
		return self::internalCreate($serverSoundHandle, null, $soundEvent);
	}

	public function getServerSoundHandle() : int{ return $this->serverSoundHandle; }

	/** >= ProtocolInfo::PROTOCOL_1_26_40; null when decoded from an older protocol */
	public function getEvent() : ?SoundDataEvent{ return $this->event; }

	/** <= ProtocolInfo::PROTOCOL_1_26_30 */
	public function getSoundEvent() : string{ return $this->soundEvent; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundUpdateSoundData($this);
	}
}
