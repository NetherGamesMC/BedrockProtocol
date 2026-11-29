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

namespace pocketmine\network\mcpe\protocol\version\v1_20_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\command\CommandPermissions;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandOverloadRawData;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandRawData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\CommandRawDataLayout as Root;

#[OverridesLayout(Root::class)]
class CommandRawDataLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CommandRawData{
		$name = $d->string($source->getName());
		$description = $d->string($source->getDescription());
		$flags = $d->unsignedShortLE($source->getFlags());
		$permission = CommandPermissions::fromOrdinal($d->unsignedByte((CommandPermissions::tryFrom($source->getPermission()) ?? throw new InvalidPacketDataException("Invalid command permission \"{$source->getPermission()}\""))->toOrdinal()))->value;
		$aliasEnumIndex = $d->signedIntLE($source->getAliasEnumIndex());
		$chainedSubCommandDataIndexes = $d->list($source->getChainedSubCommandDataIndexes(), static fn(PacketDescriber $d, ?int $v) : int => $d->unsignedShortLE($v));
		$overloads = $d->list($source->getOverloads(), static fn(PacketDescriber $d, ?CommandOverloadRawData $v) : CommandOverloadRawData => $d->object($v, $d->getLayouts()->commandOverloadRawData));

		return new CommandRawData($name, $description, $flags, $permission, $aliasEnumIndex, $chainedSubCommandDataIndexes, $overloads);
	}
}
