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

namespace pocketmine\network\mcpe\protocol\version\v1_26_50\layout;

use pocketmine\math\Vector2;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequest;
use pocketmine\network\mcpe\protocol\types\ItemInteractionData;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputVehicleInfo;
use pocketmine\network\mcpe\protocol\types\PlayerBlockAction;
use pocketmine\network\mcpe\protocol\version\v1_26_40\layout\PlayerAuthInputLayout as Previous;

#[DescribesPacket(PlayerAuthInputPacket::class)]
class PlayerAuthInputLayout extends Previous{

	protected function describeInputFlags(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$this->describeFlagList($d, $p);
	}

	protected function describeOptionals(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->itemInteractionData = $d->optional($p->itemInteractionData, static fn(PacketDescriber $d, ?ItemInteractionData $data) : ItemInteractionData => $d->object($data, $d->getLayouts()->itemInteractionData));
		$p->itemStackRequest = $d->optional($p->itemStackRequest, static fn(PacketDescriber $d, ?ItemStackRequest $request) : ItemStackRequest => $d->object($request, $d->getLayouts()->itemStackRequest));
		$p->blockActions = $d->optional($p->blockActions, static fn(PacketDescriber $d, ?array $actions) : array => $d->list($actions, static fn(PacketDescriber $d, ?PlayerBlockAction $action) : PlayerBlockAction => $d->object($action, $d->getLayouts()->playerBlockAction)));
		$p->vehicleInfo = $this->describeVehicleInfo($d, $p->vehicleInfo);
	}

	protected function describeVehicleInfo(PacketDescriber $d, ?PlayerAuthInputVehicleInfo $info) : ?PlayerAuthInputVehicleInfo{
		$vehicleRotation = $d->optional($info?->getVehicleRotation(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$vehicleActorUniqueId = $d->optional($info?->getPredictedVehicleActorUniqueId(), static fn(PacketDescriber $d, ?int $v) : int => $d->actorUniqueId($v));
		if($vehicleRotation !== null && $vehicleActorUniqueId !== null){
			return new PlayerAuthInputVehicleInfo($vehicleRotation, $vehicleActorUniqueId);
		}
		if($vehicleRotation === null && $vehicleActorUniqueId === null){
			return null;
		}
		throw new InvalidPacketDataException("Vehicle rotation and actor unique ID must both be present or both be absent");
	}
}
