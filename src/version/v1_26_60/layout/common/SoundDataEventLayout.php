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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\sound\SoundDataEvent;
use pocketmine\network\mcpe\protocol\types\sound\SoundDataEventType;
use pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common\SoundDataEventLayout as Root;

#[OverridesLayout(Root::class)]
class SoundDataEventLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : SoundDataEvent{
		$variantIndex = $d->unsignedVarInt($source->getType()->value);
		$type = SoundDataEventType::fromPacket($d->unsignedByte($source->getType()->value));
		if($variantIndex !== $type->value){
			throw new InvalidPacketDataException("Sound data event type mismatch: variant index $variantIndex, type $type->value");
		}

		return $this->describeEvent($d, $source, $type);
	}
}
