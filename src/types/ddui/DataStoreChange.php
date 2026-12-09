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

namespace pocketmine\network\mcpe\protocol\types\ddui;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValue;
use pocketmine\network\mcpe\protocol\types\cereal\DynamicValueType;
use pocketmine\network\mcpe\protocol\types\ddui\update\DataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;

/**
 * @see ClientboundDataStorePacket
 */
final class DataStoreChange implements DataStoreOperation{
	use GetTypeIdFromConstTrait;

	public const ID = DataStoreOperationType::CHANGE;

	public function __construct(
		private string $name,
		private string $property,
		private int $updateCount,
		private ?DynamicValue $data,
		private ?DataStoreUpdateValue $value = null,
	){}

	public function getName() : string{ return $this->name; }

	public function getProperty() : string{ return $this->property; }

	public function getUpdateCount() : int{ return $this->updateCount; }

	/** < ProtocolInfo::PROTOCOL_1_26_70 */
	public function getData() : ?DynamicValue{ return $this->data; }

	/** >= ProtocolInfo::PROTOCOL_1_26_70 */
	public function getValue() : ?DataStoreUpdateValue{ return $this->value; }

	public static function read(ByteBufferReader $in, int $protocolId) : self{
		$name = CommonTypes::getString($in);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			$updateCount = LE::readUnsignedInt($in);
			$value = DataStoreUpdateValue::read($in);

			return new self($name, "", $updateCount, null, $value);
		}

		$property = CommonTypes::getString($in);
		$updateCount = LE::readUnsignedInt($in);

		$type = LE::readUnsignedInt($in);
		$data = DynamicValue::read($in, $type);

		return new self(
			$name,
			$property,
			$updateCount,
			$data,
		);
	}

	public function write(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::putString($out, $this->name);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			LE::writeUnsignedInt($out, $this->updateCount);
			$value = $this->value ?? throw new \InvalidArgumentException("A value is required for protocol $protocolId");
			VarInt::writeUnsignedInt($out, $value->getTypeId());
			$value->write($out);
			return;
		}

		CommonTypes::putString($out, $this->property);
		LE::writeUnsignedInt($out, $this->updateCount);

		//TODO: yucky, we really need to revamp how unions are handled :(
		$type = $this->data?->getTypeId() ?? DynamicValueType::NULL;
		LE::writeUnsignedInt($out, $type);
		$this->data?->write($out);
	}
}
