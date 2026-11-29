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
namespace pocketmine\network\mcpe\protocol\types\recipe;

/**
 * Only used by protocols older than 1.26.40.
 */
final class IntIdMetaItemDescriptor implements ItemDescriptor{

	public function __construct(
		private int $id,
		private int $meta
	){
		if($id === 0 && $meta !== 0){
			throw new \InvalidArgumentException("Meta cannot be non-zero for air");
		}
	}

	public function getDescriptorType() : ItemDescriptorType{
		return ItemDescriptorType::INT_ID_META;
	}

	public function getId() : int{ return $this->id; }

	public function getMeta() : int{ return $this->meta; }
}
