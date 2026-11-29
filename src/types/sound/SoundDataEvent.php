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

namespace pocketmine\network\mcpe\protocol\types\sound;

use pocketmine\network\mcpe\protocol\ClientboundUpdateSoundDataPacket;

/**
 * @see ClientboundUpdateSoundDataPacket
 */
final class SoundDataEvent{

	public function __construct(
		private SoundDataEventType $type,
		private ?float $volume,
		private ?float $pitch,
		private ?float $duration,
		private ?float $targetVolume,
		private ?float $seconds,
	){}

	public static function stop() : self{
		return new self(
			SoundDataEventType::STOP,
			null,
			null,
			null,
			null,
			null
		);
	}

	public static function setVolume(float $volume) : self{
		return new self(
			SoundDataEventType::SET_VOLUME,
			$volume,
			null,
			null,
			null,
			null
		);
	}

	public static function setPitch(float $pitch) : self{
		return new self(
			SoundDataEventType::SET_PITCH,
			null,
			$pitch,
			null,
			null,
			null
		);
	}

	public static function fade(float $duration, float $targetVolume) : self{
		return new self(
			SoundDataEventType::FADE,
			null,
			null,
			$duration,
			$targetVolume,
			null
		);
	}

	public static function seekTo(float $seconds) : self{
		return new self(
			SoundDataEventType::SEEK_TO,
			null,
			null,
			null,
			null,
			$seconds
		);
	}

	public static function pause() : self{
		return new self(
			SoundDataEventType::PAUSE,
			null,
			null,
			null,
			null,
			null
		);
	}

	public static function resume() : self{
		return new self(
			SoundDataEventType::RESUME,
			null,
			null,
			null,
			null,
			null
		);
	}

	public function getType() : SoundDataEventType{ return $this->type; }

	public function getVolume() : ?float{ return $this->volume; }

	public function getPitch() : ?float{ return $this->pitch; }

	public function getDuration() : ?float{ return $this->duration; }

	public function getTargetVolume() : ?float{ return $this->targetVolume; }

	public function getSeconds() : ?float{ return $this->seconds; }
}
