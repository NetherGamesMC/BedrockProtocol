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

namespace pocketmine\network\mcpe\protocol\version\v1_21_130\layout;

use pocketmine\network\mcpe\protocol\ClientboundDebugRendererPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\DebugMarkerData;

/**
 * @phpstan-extends PacketLayout<ClientboundDebugRendererPacket>
 */
#[DescribesPacket(ClientboundDebugRendererPacket::class)]
class ClientboundDebugRendererLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->type = $d->string($p->type ?? null);
		$p->data = $d->optional($p->data, static fn(PacketDescriber $d, ?DebugMarkerData $data) : DebugMarkerData => $d->object($data, $d->getLayouts()->debugMarkerData));
	}
}
