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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\shape\PacketShapeData;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeType;
use pocketmine\network\mcpe\protocol\version\v1_21_90\layout\common\PacketShapeDataLayout as Root;

#[OverridesLayout(Root::class)]
class PacketShapeDataLayout extends Root{
	/**
	 * @return array{int|null, int|null, PrimitiveShapePayload|null}
	 */
	protected function describeTail(PacketDescriber $d, PacketShapeData $source, ?PrimitiveShapeType $type) : array{
		$dimensionId = $d->optional($source->getDimensionId(), static fn(PacketDescriber $d, ?int $dimensionId) : int => $d->signedVarInt($dimensionId));
		$attachedToEntityId = $d->optional($source->getAttachedToEntityId(), fn(PacketDescriber $d, ?int $id) : int => $this->describeAttachedEntity($d, $id));
		return [$dimensionId, $attachedToEntityId, $this->describePayload($d, $source->getPayload(), $type)];
	}

	protected function describeAttachedEntity(PacketDescriber $d, ?int $id) : int{
		return $d->actorRuntimeId($id);
	}
}
