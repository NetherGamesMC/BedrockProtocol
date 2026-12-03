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

namespace pocketmine\network\mcpe\protocol\version\v1_21_130\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\command\CommandOutputMessage;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\CommandOutputMessageLayout as Root;

#[OverridesLayout(Root::class)]
class CommandOutputMessageLayout extends Root{

	public function describe(PacketDescriber $d, object $source) : CommandOutputMessage{
		$message = new CommandOutputMessage();
		$message->messageId = $d->string($source->messageId);
		$message->isInternal = $d->bool($source->isInternal);
		$message->parameters = $d->list(
			$source->parameters,
			static fn(PacketDescriber $d, ?string $parameter) : string => $d->string($parameter)
		);

		return $message;
	}
}
