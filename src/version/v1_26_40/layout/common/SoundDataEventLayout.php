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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\sound\SoundDataEvent;
use pocketmine\network\mcpe\protocol\types\sound\SoundDataEventType;

/**
 * @phpstan-extends TypeLayout<SoundDataEvent>
 */
class SoundDataEventLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : SoundDataEvent{
		$type = SoundDataEventType::fromPacket($d->unsignedVarInt($source->getType()->value));

		return $this->describeEvent($d, $source, $type);
	}

	protected function describeEvent(PacketDescriber $d, SoundDataEvent $source, SoundDataEventType $type) : SoundDataEvent{
		return match($type){
			SoundDataEventType::STOP => SoundDataEvent::stop(),
			SoundDataEventType::SET_VOLUME => SoundDataEvent::setVolume($d->floatLE($source->getVolume())),
			SoundDataEventType::SET_PITCH => SoundDataEvent::setPitch($d->floatLE($source->getPitch())),
			SoundDataEventType::FADE => SoundDataEvent::fade($d->floatLE($source->getDuration()), $d->floatLE($source->getTargetVolume())),
			SoundDataEventType::SEEK_TO => SoundDataEvent::seekTo($d->floatLE($source->getSeconds())),
			SoundDataEventType::PAUSE => SoundDataEvent::pause(),
			SoundDataEventType::RESUME => SoundDataEvent::resume(),
		};
	}

	protected function createBlank() : SoundDataEvent{
		return SoundDataEvent::stop();
	}
}
