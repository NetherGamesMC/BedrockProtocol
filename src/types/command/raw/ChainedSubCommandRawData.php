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

namespace pocketmine\network\mcpe\protocol\types\command\raw;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\ListSizeLimits;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function count;

final class ChainedSubCommandRawData{

	/**
	 * @param ChainedSubCommandValueRawData[] $valueData
	 * @phpstan-param list<ChainedSubCommandValueRawData> $valueData
	 */
	public function __construct(
		private string $name,
		private array $valueData
	){}

	public function getName() : string{ return $this->name; }

	/**
	 * @return ChainedSubCommandValueRawData[]
	 * @phpstan-return list<ChainedSubCommandValueRawData>
	 */
	public function getValueData() : array{ return $this->valueData; }

	public static function read(ByteBufferReader $in, int $protocolId) : self{
		$name = CommonTypes::getString($in);

		$valueData = CommonTypes::readList($in, static fn(ByteBufferReader $in) => ChainedSubCommandValueRawData::read($in, $protocolId), ListSizeLimits::COMMAND_CHAINED_SUBCOMMAND_VALUES);

		return new self($name, $valueData);
	}

	public function write(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::putString($out, $this->name);

		VarInt::writeUnsignedInt($out, count($this->valueData));
		foreach($this->valueData as $valueDatum){
			$valueDatum->write($out, $protocolId);
		}
	}

}
