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

final class CameraFovInstruction{

	public function __construct(
		private float $fieldOfView,
		private float $easeTime,
		private CameraSetInstructionEaseType $easeType,
		private bool $clear,
	){}

	public function getFieldOfView() : float{ return $this->fieldOfView; }

	public function getEaseTime() : float{ return $this->easeTime; }

	public function getEaseType() : CameraSetInstructionEaseType{ return $this->easeType; }

	public function getClear() : bool{ return $this->clear; }
}
