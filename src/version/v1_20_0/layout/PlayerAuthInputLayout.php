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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\types\InputMode;
use pocketmine\network\mcpe\protocol\types\InteractionMode;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputFlags;
use pocketmine\network\mcpe\protocol\types\PlayerBlockAction;
use pocketmine\network\mcpe\protocol\types\PlayMode;

/**
 * @phpstan-extends PacketLayout<PlayerAuthInputPacket>
 */
#[DescribesPacket(PlayerAuthInputPacket::class, id: PlayerAuthInputPacket::NETWORK_ID)]
class PlayerAuthInputLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->pitch = $d->floatLE($p->pitch ?? null);
		$p->yaw = $d->floatLE($p->yaw ?? null);
		$p->position = $d->vector3($p->position ?? null);
		$p->moveVecX = $d->floatLE($p->moveVecX ?? null);
		$p->moveVecZ = $d->floatLE($p->moveVecZ ?? null);
		$p->headYaw = $d->floatLE($p->headYaw ?? null);
		$this->describeInputFlags($d, $p);
		$this->describeModes($d, $p);
		$this->describeLook($d, $p);
		$p->tick = $d->unsignedVarLong($p->tick ?? null);
		$p->delta = $d->vector3($p->delta ?? null);
		$this->describeOptionals($d, $p);
		$p->analogMoveVecX = $d->floatLE($p->analogMoveVecX ?? null);
		$p->analogMoveVecZ = $d->floatLE($p->analogMoveVecZ ?? null);
		$this->describeTail($d, $p);
	}

	protected function describeInputFlags(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->inputFlags = $d->mapped(
			$p->inputFlags ?? null,
			static fn(PacketDescriber $d, ?BitSet $flags) : BitSet => $d->bitSet($flags, 64),
			self::normalizeFlags(...),
			fn(BitSet $flags) : BitSet => self::flagsWithParts($flags, $p, false)
		);
	}

	protected function describeModes(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		$p->inputMode = InputMode::fromPacket($d->unsignedVarInt(($p->inputMode ?? null)?->value));
		$p->playMode = PlayMode::fromPacket($d->unsignedVarInt(($p->playMode ?? null)?->value));
		$p->interactionMode = InteractionMode::fromPacket($d->unsignedVarInt(($p->interactionMode ?? null)?->value));
	}

	protected function describeLook(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		if($p->playMode === PlayMode::REALITY){
			$p->vrGazeDirection = $d->vector3($p->vrGazeDirection);
		}
	}

	protected function describeOptionals(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
		if($p->inputFlags->get(PlayerAuthInputFlags::PERFORM_ITEM_INTERACTION)){
			$p->itemInteractionData = $d->object($p->itemInteractionData, $d->getLayouts()->itemInteractionData);
		}
		if($p->inputFlags->get(PlayerAuthInputFlags::PERFORM_ITEM_STACK_REQUEST)){
			$p->itemStackRequest = $d->object($p->itemStackRequest, $d->getLayouts()->itemStackRequest);
		}
		if($p->inputFlags->get(PlayerAuthInputFlags::PERFORM_BLOCK_ACTIONS)){
			$p->blockActions = $d->list($p->blockActions ?? [], static fn(PacketDescriber $d, ?PlayerBlockAction $action) : PlayerBlockAction => $d->object($action, $d->getLayouts()->playerBlockAction), static fn(PacketDescriber $d, ?int $count) : int => $d->signedVarInt($count));
		}
	}

	protected function describeTail(PacketDescriber $d, PlayerAuthInputPacket $p) : void{
	}

	protected static function normalizeFlags(BitSet $wire) : BitSet{
		$flags = new BitSet(PlayerAuthInputFlags::NUMBER_OF_FLAGS);
		for($i = 0, $length = $wire->getLength(); $i < $length; ++$i){
			if($wire->get($i)){
				$flags->set($i, true);
			}
		}
		return $flags;
	}

	protected static function flagsWithParts(BitSet $flags, PlayerAuthInputPacket $p, bool $vehicle) : BitSet{
		$flags = clone $flags;
		$flags->set(PlayerAuthInputFlags::PERFORM_ITEM_INTERACTION, $p->itemInteractionData !== null);
		$flags->set(PlayerAuthInputFlags::PERFORM_ITEM_STACK_REQUEST, $p->itemStackRequest !== null);
		$flags->set(PlayerAuthInputFlags::PERFORM_BLOCK_ACTIONS, $p->blockActions !== null);
		if($vehicle && $p->vehicleInfo !== null){
			$flags->set(PlayerAuthInputFlags::IN_CLIENT_PREDICTED_VEHICLE, true);
		}
		return $flags;
	}
}
