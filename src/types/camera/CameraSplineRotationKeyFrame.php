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

namespace pocketmine\network\mcpe\protocol\types\camera;

use pocketmine\math\Vector3;

final class CameraSplineRotationKeyFrame{

	public function __construct(
		private Vector3 $rotation,
		private float $time,
		private ?CameraSetInstructionEaseType $easeType,
	){}

	public function getRotation() : Vector3{ return $this->rotation; }

	public function getTime() : float{ return $this->time; }

	public function getEaseType() : ?CameraSetInstructionEaseType{ return $this->easeType; }
}
