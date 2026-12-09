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
use pocketmine\network\mcpe\protocol\types\MusicPlaybackFailureEntry;

class ClientboundMusicPlaybackFailurePacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_MUSIC_PLAYBACK_FAILURE_PACKET;

	/**
	 * @var MusicPlaybackFailureEntry[]
	 * @phpstan-var list<MusicPlaybackFailureEntry>
	 */
	private array $failures;

	/**
	 * @generate-create-func
	 * @param MusicPlaybackFailureEntry[] $failures
	 * @phpstan-param list<MusicPlaybackFailureEntry> $failures
	 */
	public static function create(array $failures) : self{
		$result = new self;
		$result->failures = $failures;
		return $result;
	}

	/**
	 * @return MusicPlaybackFailureEntry[]
	 * @phpstan-return list<MusicPlaybackFailureEntry>
	 */
	public function getFailures() : array{ return $this->failures; }

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->failures = CommonTypes::readList($in, MusicPlaybackFailureEntry::read(...), ListSizeLimits::MUSIC_PLAYBACK_FAILURES);
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::writeList($out, $this->failures, fn(ByteBufferWriter $out, MusicPlaybackFailureEntry $v) => $v->write($out));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundMusicPlaybackFailure($this);
	}
}
