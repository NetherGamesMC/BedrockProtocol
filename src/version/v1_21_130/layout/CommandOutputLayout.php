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

use pocketmine\network\mcpe\protocol\CommandOutputPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\command\CommandOutputMessage;

/**
 * @phpstan-extends PacketLayout<CommandOutputPacket>
 */
#[DescribesPacket(CommandOutputPacket::class)]
class CommandOutputLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->originData = $d->object($p->originData ?? null, $d->getLayouts()->commandOriginData);
		$p->outputType = $d->string($p->outputType ?? null);
		$p->successCount = $d->unsignedIntLE($p->successCount ?? null);
		$p->messages = $d->list(
			$p->messages,
			static fn(PacketDescriber $d, ?CommandOutputMessage $message) : CommandOutputMessage => $d->object($message, $d->getLayouts()->commandOutputMessage),
			null,
			PHP_INT_MAX,
			2
		);
		$p->data = $d->optional($p->data, static fn(PacketDescriber $d, ?string $data) : string => $d->string($data));
	}
}
