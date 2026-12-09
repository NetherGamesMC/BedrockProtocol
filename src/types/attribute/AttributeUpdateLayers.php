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
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\ListSizeLimits;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function count;

/**
 * @see ClientboundAttributeLayerSyncPacket
 */
final class AttributeUpdateLayers extends AttributeLayerSyncPayload{
	public const ID = AttributeLayerSyncType::UPDATE_LAYERS;

	/**
	 * @param AttributeLayer[] $layers
	 * @phpstan-param list<AttributeLayer> $layers
	 */
	public function __construct(
		private array $layers,
	){}

	public function getTypeId() : int{
		return self::ID;
	}

	/**
	 * @return AttributeLayer[]
	 * @phpstan-return list<AttributeLayer>
	 */
	public function getLayers() : array{ return $this->layers; }

	public static function read(ByteBufferReader $in, int $protocolId) : self{
		$layers = CommonTypes::readList($in, static fn(ByteBufferReader $in) => AttributeLayer::read($in, $protocolId), ListSizeLimits::ATTRIBUTE_UPDATE_LAYERS);

		return new self(
			$layers,
		);
	}

	public function write(ByteBufferWriter $out, int $protocolId) : void{
		VarInt::writeUnsignedInt($out, count($this->layers));
		foreach($this->layers as $layer){
			$layer->write($out, $protocolId);
		}
	}
}
