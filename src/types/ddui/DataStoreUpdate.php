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
use pocketmine\network\mcpe\protocol\types\ddui\update\BoolDataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\ddui\update\DataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\ddui\update\DataStoreUpdateValueType;
use pocketmine\network\mcpe\protocol\types\ddui\update\DoubleDataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\ddui\update\StringDataStoreUpdateValue;
use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;

/**
 * @see ServerboundDataStorePacket
 * @see ClientboundDataStorePacket
 */
final class DataStoreUpdate implements DataStoreOperation{
	use GetTypeIdFromConstTrait;

	public const ID = DataStoreOperationType::UPDATE;

	public function __construct(
		private string $name,
		private string $property,
		private string $path,
		private DataStoreUpdateValue $data,
		private int $updateCount,
		private int $pathUpdateCount,
	){}

	public function getName() : string{ return $this->name; }

	public function getProperty() : string{ return $this->property; }

	public function getPath() : string{ return $this->path; }

	public function getData() : DataStoreUpdateValue{ return $this->data; }

	public function getUpdateCount() : int{ return $this->updateCount; }

	public function getPathUpdateCount() : int{ return $this->pathUpdateCount; }

	public static function read(ByteBufferReader $in, int $protocolId) : self{
		$name = CommonTypes::getString($in);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			$data = DataStoreUpdateValue::read($in);
			$updateCount = LE::readUnsignedInt($in);

			return new self($name, "", "", $data, $updateCount, -1);
		}

		$property = CommonTypes::getString($in);
		$path = CommonTypes::getString($in);

		$data = DataStoreUpdateValue::read($in);

		$updateCount = LE::readUnsignedInt($in);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_0){
			$pathUpdateCount = LE::readUnsignedInt($in);
		}

		return new self(
			$name,
			$property,
			$path,
			$data,
			$updateCount,
			$pathUpdateCount ?? -1,
		);
	}

	public function write(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::putString($out, $this->name);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			VarInt::writeUnsignedInt($out, $this->data->getTypeId());
			$this->data->write($out);
			LE::writeUnsignedInt($out, $this->updateCount);
			return;
		}
		CommonTypes::putString($out, $this->property);
		CommonTypes::putString($out, $this->path);
		VarInt::writeUnsignedInt($out, $this->data->getTypeId());
		$this->data->write($out);
		LE::writeUnsignedInt($out, $this->updateCount);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_0) {
			LE::writeUnsignedInt($out, $this->pathUpdateCount);
		}
	}
}
