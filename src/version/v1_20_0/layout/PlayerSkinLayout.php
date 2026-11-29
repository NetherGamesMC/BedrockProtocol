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
use pocketmine\network\mcpe\protocol\layout\DescribesLegacyTrustedSkinFlag;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerSkinPacket;

/**
 * @phpstan-extends PacketLayout<PlayerSkinPacket>
 */
#[DescribesPacket(PlayerSkinPacket::class, id: PlayerSkinPacket::NETWORK_ID)]
class PlayerSkinLayout extends PacketLayout{
	use DescribesLegacyTrustedSkinFlag;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->uuid = $d->uuid($p->uuid ?? null);
		$p->skin = $d->object($p->skin ?? null, $d->getLayouts()->skinData);
		$p->newSkinName = $d->string($p->newSkinName);
		$p->oldSkinName = $d->string($p->oldSkinName);
		$this->describeTrustedSkinFlag($d, $p->skin);
	}
}
