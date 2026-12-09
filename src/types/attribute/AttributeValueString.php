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

namespace pocketmine\network\mcpe\protocol\types\attribute;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class AttributeValueString extends AttributeValue{
	public const ID = AttributeValueType::STRING;

	public const OPERATION_OVERRIDE = "override";

	public function __construct(
		private string $value,
		private string $operation,
	){}

	public function getValue() : string{ return $this->value; }

	public function getOperation() : string{ return $this->operation; }

	public function getTypeId() : int{
		return self::ID;
	}

	public static function read(ByteBufferReader $in) : self{
		$value = CommonTypes::getString($in);
		$operation = CommonTypes::getString($in);

		return new self(
			$value,
			$operation
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->value);
		CommonTypes::putString($out, $this->operation);
	}
}
