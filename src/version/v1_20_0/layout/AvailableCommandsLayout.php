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

use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\command\CommandSoftEnum;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandEnumConstraintRawData;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandEnumRawData;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandRawData;
use function count;

/**
 * @phpstan-extends PacketLayout<AvailableCommandsPacket>
 */
#[DescribesPacket(AvailableCommandsPacket::class, id: AvailableCommandsPacket::NETWORK_ID)]
class AvailableCommandsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->enumValues = $d->list($p->enumValues, static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$p->postfixes = $d->list($p->postfixes, static fn(PacketDescriber $d, ?string $v) : string => $d->string($v));
		$this->describeEnums($d, $p);
		$this->describeCommands($d, $p);
	}

	protected function describeEnums(PacketDescriber $d, AvailableCommandsPacket $p) : void{
		$valueListSize = count($p->enumValues);
		$p->enums = $d->list($p->enums, fn(PacketDescriber $d, ?CommandEnumRawData $enum) : CommandEnumRawData => $this->describeEnum($d, $enum, $valueListSize));
	}

	protected function describeEnum(PacketDescriber $d, ?CommandEnumRawData $enum, int $valueListSize) : CommandEnumRawData{
		$name = $d->string($enum?->getName());
		$describeIndex = match(true){
			$valueListSize < 256 => static fn(PacketDescriber $d, ?int $index) : int => $d->unsignedByte($index),
			$valueListSize < 65536 => static fn(PacketDescriber $d, ?int $index) : int => $d->unsignedShortLE($index),
			default => static fn(PacketDescriber $d, ?int $index) : int => $d->unsignedIntLE($index),
		};
		$valueIndexes = $d->list($enum?->getValueIndexes(), $describeIndex);

		return new CommandEnumRawData($name, $valueIndexes);
	}

	protected function describeCommands(PacketDescriber $d, AvailableCommandsPacket $p) : void{
		$p->commandData = $d->list($p->commandData, static fn(PacketDescriber $d, ?CommandRawData $v) : CommandRawData => $d->object($v, $d->getLayouts()->commandRawData));
		$p->softEnums = $d->list($p->softEnums, static fn(PacketDescriber $d, ?CommandSoftEnum $v) : CommandSoftEnum => $d->object($v, $d->getLayouts()->commandSoftEnum));
		$p->enumConstraints = $d->list($p->enumConstraints, static fn(PacketDescriber $d, ?CommandEnumConstraintRawData $v) : CommandEnumConstraintRawData => $d->object($v, $d->getLayouts()->commandEnumConstraintRawData));
	}
}
