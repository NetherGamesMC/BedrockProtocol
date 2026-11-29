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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\MapTrackedObject;

/**
 * @phpstan-extends TypeLayout<MapTrackedObject>
 */
class MapTrackedObjectLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : MapTrackedObject{
		$object = new MapTrackedObject();
		$object->type = $d->unsignedIntLE($source->type);
		if($object->type === MapTrackedObject::TYPE_BLOCK){
			$object->blockPosition = $d->blockPosition($source->blockPosition, false);
		}elseif($object->type === MapTrackedObject::TYPE_ENTITY){
			$object->actorUniqueId = $d->actorUniqueId($source->actorUniqueId);
		}else{
			throw new InvalidPacketDataException("Unknown map object type $object->type");
		}

		return $object;
	}

	protected function createBlank() : MapTrackedObject{
		$object = new MapTrackedObject();
		$object->type = MapTrackedObject::TYPE_ENTITY;
		return $object;
	}
}
