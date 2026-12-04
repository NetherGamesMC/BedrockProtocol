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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout;

use pocketmine\math\Vector2;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\types\InputMode;
use pocketmine\network\mcpe\protocol\types\InteractionMode;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequest;
use pocketmine\network\mcpe\protocol\types\ItemInteractionData;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputFlags;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputVehicleInfo;
use pocketmine\network\mcpe\protocol\types\PlayerBlockAction;
use pocketmine\network\mcpe\protocol\types\PlayMode;
use pocketmine\network\mcpe\protocol\version\v1_21_50\layout\PlayerAuthInputLayout as Previous;
use function min;

#[DescribesPacket(PlayerAuthInputPacket::class)]
class PlayerAuthInputLayout extends Previous{

	protected function describeInputFlags(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$d->dummyOptional();
		$this->describeFlagList($d, $p);
	}

	protected function describeFlagList(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->inputFlags = $d->mapped(
			$p->inputFlags ?? null,
			static fn(PacketDescriber $d, ?array $indexes) : array => $d->list($indexes, static fn(PacketDescriber $d, ?int $index) : int => $d->signedVarInt($index)),
			self::flagsFromIndexes(...),
			self::flagsToIndexes(...)
		);
	}

	/**
	 * @param int[] $indexes
	 * @phpstan-param list<int> $indexes
	 */
	private static function flagsFromIndexes(array $indexes) : BitSet{
		$flags = new BitSet(PlayerAuthInputFlags::NUMBER_OF_FLAGS);
		foreach($indexes as $flag){
			if($flag < 0 || $flag >= PlayerAuthInputFlags::NUMBER_OF_FLAGS){
				throw new InvalidPacketDataException("Input flag $flag is out of range");
			}
			if($flags->get($flag)){
				throw new InvalidPacketDataException("Duplicate input flag $flag");
			}
			$flags->set($flag, true);
		}
		return $flags;
	}

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	private static function flagsToIndexes(BitSet $flags) : array{
		$indexes = [];
		for($i = 0, $count = min($flags->getLength(), PlayerAuthInputFlags::NUMBER_OF_FLAGS); $i < $count; ++$i){
			if($flags->get($i)){
				$indexes[] = $i;
			}
		}
		return $indexes;
	}

	protected function describeModes(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->inputMode = InputMode::fromPacket($d->unsignedVarInt(($p->inputMode ?? null)?->value));
		$p->playMode = PlayMode::fromPacket($d->unsignedVarInt(($p->playMode ?? null)?->value));
		$p->interactionMode = InteractionMode::fromPacket($d->signedVarInt(($p->interactionMode ?? null)?->value));
	}

	protected function describeOptionals(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->itemInteractionData = $d->doubleOptional($p->itemInteractionData, static fn(PacketDescriber $d, ?ItemInteractionData $data) : ItemInteractionData => $d->object($data, $d->getLayouts()->itemInteractionData));
		$p->itemStackRequest = $d->doubleOptional($p->itemStackRequest, static fn(PacketDescriber $d, ?ItemStackRequest $request) : ItemStackRequest => $d->object($request, $d->getLayouts()->itemStackRequest));
		$p->blockActions = $d->doubleOptional($p->blockActions, static fn(PacketDescriber $d, ?array $actions) : array => $d->list($actions, static fn(PacketDescriber $d, ?PlayerBlockAction $action) : PlayerBlockAction => $d->object($action, $d->getLayouts()->playerBlockAction)));
		$p->vehicleInfo = $this->describeVehicleInfo($d, $p->vehicleInfo);
	}

	protected function describeVehicleInfo(PacketDescriber $d, ?PlayerAuthInputVehicleInfo $info) : ?PlayerAuthInputVehicleInfo{
		$vehicleRotation = $d->doubleOptional($info?->getVehicleRotation(), static fn(PacketDescriber $d, ?Vector2 $v) : Vector2 => $d->vector2($v));
		$vehicleActorUniqueId = $d->doubleOptional($info?->getPredictedVehicleActorUniqueId(), static fn(PacketDescriber $d, ?int $v) : int => $d->actorUniqueId($v));
		if($vehicleRotation !== null && $vehicleActorUniqueId !== null){
			return new PlayerAuthInputVehicleInfo($vehicleRotation, $vehicleActorUniqueId);
		}
		if($vehicleRotation === null && $vehicleActorUniqueId === null){
			return null;
		}
		throw new InvalidPacketDataException("Vehicle rotation and actor unique ID must both be present or both be absent");
	}
}
