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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\ModalFormResponsePacket;
use pocketmine\network\mcpe\protocol\Packet;

/**
 * @phpstan-extends PacketLayout<ModalFormResponsePacket>
 */
#[DescribesPacket(ModalFormResponsePacket::class, id: ModalFormResponsePacket::NETWORK_ID)]
class ModalFormResponseLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->formId = $d->unsignedVarInt($p->formId ?? null);
		$p->formData = $d->optional($p->formData ?? null, static fn(PacketDescriber $d, ?string $item) : string => $d->string($item));
		$p->cancelReason = $d->optional($p->cancelReason ?? null, static fn(PacketDescriber $d, ?int $item) : int => $d->unsignedByte($item));
	}
}
