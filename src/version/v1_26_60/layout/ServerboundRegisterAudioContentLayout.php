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

namespace pocketmine\network\mcpe\protocol\version\v1_26_60\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ServerboundRegisterAudioContentPacket;
use pocketmine\network\mcpe\protocol\types\sound\AudioContentRegistrationEntry;

/**
 * @phpstan-extends PacketLayout<ServerboundRegisterAudioContentPacket>
 */
#[DescribesPacket(ServerboundRegisterAudioContentPacket::class, id: ServerboundRegisterAudioContentPacket::NETWORK_ID)]
class ServerboundRegisterAudioContentLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->registrations = $d->list(
			$p->registrations ?? null,
			static fn(PacketDescriber $d, ?AudioContentRegistrationEntry $item) : AudioContentRegistrationEntry => $d->object($item, $d->getLayouts()->audioContentRegistrationEntry),
			null, PHP_INT_MAX, 4
		);
	}
}
