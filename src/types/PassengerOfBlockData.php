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

namespace pocketmine\network\mcpe\protocol\types;

use pocketmine\math\Vector3;

/**
 * Spec name: PassengerOfBlockArguments
 */
final class PassengerOfBlockData{

	public function __construct(
		private readonly BlockPosition $blockPos,
		private readonly Vector3 $offset,
		private readonly float $rotation,
		private readonly float $rotationLimit,
		private readonly EmoteType $emoteType
	){
	}

	public function getBlockPos() : BlockPosition{
		return $this->blockPos;
	}

	public function getOffset() : Vector3{
		return $this->offset;
	}

	public function getRotation() : float{
		return $this->rotation;
	}

	public function getRotationLimit() : float{
		return $this->rotationLimit;
	}

	public function getEmoteType() : EmoteType{
		return $this->emoteType;
	}
}
