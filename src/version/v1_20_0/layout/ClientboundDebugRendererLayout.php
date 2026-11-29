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

use pocketmine\network\mcpe\protocol\ClientboundDebugRendererPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use function array_search;

/**
 * @phpstan-extends PacketLayout<ClientboundDebugRendererPacket>
 */
#[DescribesPacket(ClientboundDebugRendererPacket::class, id: ClientboundDebugRendererPacket::NETWORK_ID)]
class ClientboundDebugRendererLayout extends PacketLayout{
	private const TRANSLATION = [
		ClientboundDebugRendererPacket::TYPE_CLEAR => 1,
		ClientboundDebugRendererPacket::TYPE_ADD_CUBE => 2,
	];

	private static function typeFromId(int $id) : string{
		$type = array_search($id, self::TRANSLATION, true);
		return $type === false ? throw new InvalidPacketDataException("Invalid type id: $id") : $type;
	}

	private static function idOfType(string $type) : int{
		return self::TRANSLATION[$type] ?? throw new \InvalidArgumentException("Invalid action type: $type");
	}

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->type = $d->mapped($p->type ?? null, static fn(PacketDescriber $d, ?int $id) : int => $d->unsignedIntLE($id), self::typeFromId(...), self::idOfType(...));
		if($p->type === ClientboundDebugRendererPacket::TYPE_ADD_CUBE){
			$p->data = $d->object($p->data, $d->getLayouts()->debugMarkerData);
		}
	}
}
