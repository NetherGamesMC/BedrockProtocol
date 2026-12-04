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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\GraphicsOverrideParameterPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\GraphicsOverrideParameterType;
use pocketmine\network\mcpe\protocol\types\ParameterKeyframeValue;

/**
 * @phpstan-extends PacketLayout<GraphicsOverrideParameterPacket>
 */
#[DescribesPacket(GraphicsOverrideParameterPacket::class)]
class GraphicsOverrideParameterLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->values = $d->list($p->values, static fn(PacketDescriber $d, ?ParameterKeyframeValue $item) : ParameterKeyframeValue => $d->object($item, $d->getLayouts()->parameterKeyframeValue), null, PHP_INT_MAX, 1);
		$p->unknownFloat = $d->optional($p->unknownFloat ?? null, static fn(PacketDescriber $d, ?float $value) : float => $d->floatLE($value));
		$p->unknownVector3 = $d->optional($p->unknownVector3 ?? null, static fn(PacketDescriber $d, ?Vector3 $value) : Vector3 => $d->vector3($value));
		$p->biomeIdentifier = $d->string($p->biomeIdentifier ?? null);
		$p->playerIdentifier = $d->optional($p->playerIdentifier ?? null, static fn(PacketDescriber $d, ?string $value) : string => $d->string($value));
		$p->parameterType = GraphicsOverrideParameterType::fromPacket($d->unsignedByte(($p->parameterType ?? null)?->value));
		$p->reset = $d->bool($p->reset ?? null);
	}
}
