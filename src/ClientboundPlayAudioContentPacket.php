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

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\sound\AudioContentPlaybackType;

final class ClientboundPlayAudioContentPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PLAY_AUDIO_CONTENT_PACKET;

	private string $sharedMetadata; //compact JWT in spec
	private string $playbackContent; //compact JWT in spec
	private AudioContentPlaybackType $playbackType;
	private PlaySoundPacket $playSound;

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

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->sharedMetadata = CommonTypes::getString($in);
		$this->playbackContent = CommonTypes::getString($in);
		$this->playbackType = $protocolId >= ProtocolInfo::PROTOCOL_1_26_70 ?
			AudioContentPlaybackType::fromPacket(CommonTypes::getString($in)) :
			AudioContentPlaybackType::fromOrdinal(Byte::readUnsigned($in));
		$this->playSound = new PlaySoundPacket();
		$this->playSound->decodePayload($in, $protocolId);
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::putString($out, $this->sharedMetadata);
		CommonTypes::putString($out, $this->playbackContent);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			CommonTypes::putString($out, $this->playbackType->value);
		}elseif($this->playbackType === AudioContentPlaybackType::CONCURRENT_MUSIC){
			throw new \InvalidArgumentException("Playback type " . $this->playbackType->name . " is not supported by protocol $protocolId");
		}else{
			Byte::writeUnsigned($out, $this->playbackType->toOrdinal());
		}
		$this->playSound->encodePayload($out, $protocolId);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundPlayAudioContent($this);
	}
}
