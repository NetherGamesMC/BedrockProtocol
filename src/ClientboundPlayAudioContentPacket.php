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
use pocketmine\network\mcpe\protocol\types\sound\AudioContentPlaybackType;

#[DescribedFields]
final class ClientboundPlayAudioContentPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PLAY_AUDIO_CONTENT_PACKET;

	public string $sharedMetadata;
	public string $playbackContent;
	public AudioContentPlaybackType $playbackType;
	public PlaySoundPacket $playSound;

	/**
	 * @generate-create-func
	 */
	public static function create(string $sharedMetadata, string $playbackContent, AudioContentPlaybackType $playbackType, PlaySoundPacket $playSound) : self{
		$result = new self;
		$result->sharedMetadata = $sharedMetadata;
		$result->playbackContent = $playbackContent;
		$result->playbackType = $playbackType;
		$result->playSound = $playSound;
		return $result;
	}

	public function getSharedMetadata() : string{
		return $this->sharedMetadata;
	}

	public function getPlaybackContent() : string{
		return $this->playbackContent;
	}

	public function getPlaybackType() : AudioContentPlaybackType{
		return $this->playbackType;
	}

	public function getPlaySound() : PlaySoundPacket{
		return $this->playSound;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundPlayAudioContent($this);
	}
}
