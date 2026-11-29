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

namespace pocketmine\network\mcpe\protocol\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\types\entity\MetadataProperty;

trait DescribesEntityMetadata{

	/**
	 * @param MetadataProperty[]|null $metadata
	 * @phpstan-param array<int, MetadataProperty>|null $metadata
	 * @return MetadataProperty[]
	 * @phpstan-return array<int, MetadataProperty>
	 */
	protected function describeEntityMetadata(PacketDescriber $d, ?array $metadata) : array{
		return $d->map(
			$metadata,
			static fn(PacketDescriber $d, ?int $key) : int => $d->unsignedVarInt($key),
			static fn(PacketDescriber $d, ?MetadataProperty $property) : MetadataProperty => $d->variant($property, $d->getLayouts()->metadataProperty)
		);
	}
}
