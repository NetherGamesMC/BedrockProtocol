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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\command\CommandParameterTypes;
use pocketmine\network\mcpe\protocol\types\command\raw\CommandParameterRawData;
use function array_flip;

/**
 * @phpstan-extends TypeLayout<CommandParameterRawData>
 */
class CommandParameterRawDataLayout extends TypeLayout{

	private const TYPES_TO_WIRE = [
		CommandParameterTypes::EQUIPMENTSLOTENUM => 43,
		CommandParameterTypes::ID => 44,
		CommandParameterTypes::POSITION => 52,
		CommandParameterTypes::POSITION_FLOAT => 53,
		CommandParameterTypes::MESSAGE_ROOT => 55,
		CommandParameterTypes::RAWTEXT => 58,
		CommandParameterTypes::JSON_OBJECT => 62,
		CommandParameterTypes::BLOCK_STATE_ARRAY => 71,
		CommandParameterTypes::CODEBUILDERARGS => 74,
	];

	/**
	 * @var int[]|null
	 * @phpstan-var array<int, int>|null
	 */
	private static ?array $typesFromWire = null;

	public function describe(PacketDescriber $d, object $source) : CommandParameterRawData{
		$name = $d->string($source->getName());
		$typeInfo = $d->mapped($source->getTypeInfo(), static fn(PacketDescriber $d, ?int $typeInfo) : int => $d->unsignedIntLE($typeInfo), self::typeFromWire(...), self::typeToWire(...));
		$optional = $d->bool($source->isOptional());
		$flags = $d->unsignedByte($source->getFlags());

		return new CommandParameterRawData($name, $typeInfo, $optional, $flags);
	}

	private static function isBasicType(int $typeInfo) : bool{
		return ($typeInfo & ~(AvailableCommandsPacket::ARG_FLAG_VALID - 1)) === AvailableCommandsPacket::ARG_FLAG_VALID;
	}

	private static function typeToWire(int $typeInfo) : int{
		if(!self::isBasicType($typeInfo)){
			return $typeInfo;
		}
		$type = $typeInfo & (AvailableCommandsPacket::ARG_FLAG_VALID - 1);
		return AvailableCommandsPacket::ARG_FLAG_VALID | (self::TYPES_TO_WIRE[$type] ?? $type);
	}

	private static function typeFromWire(int $typeInfo) : int{
		if(!self::isBasicType($typeInfo)){
			return $typeInfo;
		}
		$type = $typeInfo & (AvailableCommandsPacket::ARG_FLAG_VALID - 1);
		return AvailableCommandsPacket::ARG_FLAG_VALID | ((self::$typesFromWire ??= array_flip(self::TYPES_TO_WIRE))[$type] ?? $type);
	}

	protected function createBlank() : CommandParameterRawData{
		return new CommandParameterRawData('', 0, false, 0);
	}
}
