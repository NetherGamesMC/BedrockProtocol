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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;

#[DescribedFields]
class ClientMovementPredictionSyncPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CLIENT_MOVEMENT_PREDICTION_SYNC_PACKET;

	public const FLAG_LENGTH = EntityMetadataFlags::NUMBER_OF_FLAGS;

	public BitSet $flags;

	public float $scale;
	public float $width;
	public float $height;

	public float $movementSpeed;
	public float $underwaterMovementSpeed;
	public float $lavaMovementSpeed;
	public float $jumpStrength;
	public float $health;
	public float $hunger;
	public float $frictionModifier;
	public float $bounciness;
	public float $airDragModifier;

	public int $actorUniqueId;
	public bool $actorFlyingState;

	/**
	 * @generate-create-func
	 */
	private static function internalCreate(
		BitSet $flags,
		float $scale,
		float $width,
		float $height,
		float $movementSpeed,
		float $underwaterMovementSpeed,
		float $lavaMovementSpeed,
		float $jumpStrength,
		float $health,
		float $hunger,
		float $frictionModifier,
		float $bounciness,
		float $airDragModifier,
		int $actorUniqueId,
		bool $actorFlyingState,
	) : self{
		$result = new self;
		$result->flags = $flags;
		$result->scale = $scale;
		$result->width = $width;
		$result->height = $height;
		$result->movementSpeed = $movementSpeed;
		$result->underwaterMovementSpeed = $underwaterMovementSpeed;
		$result->lavaMovementSpeed = $lavaMovementSpeed;
		$result->jumpStrength = $jumpStrength;
		$result->health = $health;
		$result->hunger = $hunger;
		$result->frictionModifier = $frictionModifier;
		$result->bounciness = $bounciness;
		$result->airDragModifier = $airDragModifier;
		$result->actorUniqueId = $actorUniqueId;
		$result->actorFlyingState = $actorFlyingState;
		return $result;
	}

	public static function create(
		BitSet $flags,
		float $scale,
		float $width,
		float $height,
		float $movementSpeed,
		float $underwaterMovementSpeed,
		float $lavaMovementSpeed,
		float $jumpStrength,
		float $health,
		float $hunger,
		float $frictionModifier,
		float $bounciness,
		float $airDragModifier,
		int $actorUniqueId,
		bool $actorFlyingState,
	) : self{
		if($flags->getLength() !== self::FLAG_LENGTH){
			throw new \InvalidArgumentException("Input flags must be " . self::FLAG_LENGTH . " bits long");
		}

		return self::internalCreate($flags, $scale, $width, $height, $movementSpeed, $underwaterMovementSpeed, $lavaMovementSpeed, $jumpStrength, $health, $hunger, $frictionModifier, $bounciness, $airDragModifier, $actorUniqueId, $actorFlyingState);
	}

	public function getFlags() : BitSet{ return $this->flags; }

	public function getScale() : float{ return $this->scale; }

	public function getWidth() : float{ return $this->width; }

	public function getHeight() : float{ return $this->height; }

	public function getMovementSpeed() : float{ return $this->movementSpeed; }

	public function getUnderwaterMovementSpeed() : float{ return $this->underwaterMovementSpeed; }

	public function getLavaMovementSpeed() : float{ return $this->lavaMovementSpeed; }

	public function getJumpStrength() : float{ return $this->jumpStrength; }

	public function getHealth() : float{ return $this->health; }

	public function getHunger() : float{ return $this->hunger; }

	public function getFrictionModifier() : float{ return $this->frictionModifier; }

	public function getBounciness() : float{ return $this->bounciness; }

	public function getAirDragModifier() : float{ return $this->airDragModifier; }

	public function getActorUniqueId() : int{ return $this->actorUniqueId; }

	public function getActorFlyingState() : bool{ return $this->actorFlyingState; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientMovementPredictionSync($this);
	}
}
