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

use pocketmine\network\mcpe\protocol\CommandOutputPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\command\CommandOutputMessage;

/**
 * @phpstan-extends PacketLayout<CommandOutputPacket>
 */
#[DescribesPacket(CommandOutputPacket::class, id: CommandOutputPacket::NETWORK_ID)]
class CommandOutputLayout extends PacketLayout{

	private const IDS = [
		CommandOutputPacket::TYPE_LAST => 1,
		CommandOutputPacket::TYPE_SILENT => 2,
		CommandOutputPacket::TYPE_ALL => 3,
		CommandOutputPacket::TYPE_DATA_SET => 4,
	];
	private const TYPES = [
		1 => CommandOutputPacket::TYPE_LAST,
		2 => CommandOutputPacket::TYPE_SILENT,
		3 => CommandOutputPacket::TYPE_ALL,
		4 => CommandOutputPacket::TYPE_DATA_SET,
	];

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->originData = $d->object($p->originData ?? null, $d->getLayouts()->commandOriginData);
		$p->outputType = $d->mapped(
			$p->outputType ?? null,
			static fn(PacketDescriber $d, ?int $id) : int => $d->unsignedByte($id),
			static fn(int $id) : string => self::TYPES[$id] ?? throw new InvalidPacketDataException("Invalid output type id: $id"),
			static fn(string $type) : int => self::IDS[$type] ?? throw new \InvalidArgumentException("Invalid output type: $type")
		);
		$p->successCount = $d->unsignedVarInt($p->successCount ?? null);
		$p->messages = $d->list(
			$p->messages,
			static fn(PacketDescriber $d, ?CommandOutputMessage $message) : CommandOutputMessage => $d->object($message, $d->getLayouts()->commandOutputMessage),
			null,
			PHP_INT_MAX,
			2
		);
		if($p->outputType === CommandOutputPacket::TYPE_DATA_SET){
			$p->data = $d->string($p->data);
		}
	}
}
