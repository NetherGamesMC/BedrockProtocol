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
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\StructureTemplateDataRequestPacket;

/**
 * @phpstan-extends PacketLayout<StructureTemplateDataRequestPacket>
 */
#[DescribesPacket(StructureTemplateDataRequestPacket::class, id: StructureTemplateDataRequestPacket::NETWORK_ID)]
class StructureTemplateDataRequestLayout extends PacketLayout{
	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->structureTemplateName = $d->string($p->structureTemplateName ?? null);
		$p->structureBlockPosition = $d->blockPosition($p->structureBlockPosition ?? null, false);
		$p->structureSettings = $d->object($p->structureSettings ?? null, $d->getLayouts()->structureSettings);
		$p->requestType = $d->unsignedByte($p->requestType ?? null);
	}
}
