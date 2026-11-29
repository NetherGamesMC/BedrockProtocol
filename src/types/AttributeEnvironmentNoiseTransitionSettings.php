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

use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;

/**
 * @see AttributeEnvironmentNoiseTransition
 */
final class AttributeEnvironmentNoiseTransitionSettings{

	public function __construct(
		private int $totalTransitionTicks,
		private int $currentTransitionTicks,
		private CameraSetInstructionEaseType $easeType,
		private string $clockName,
		private int $localTransitionTicks,
		private string $noiseName,
		private NoiseAlignment $noiseAlignment
	){}

	public function getTotalTransitionTicks() : int{ return $this->totalTransitionTicks; }

	public function getCurrentTransitionTicks() : int{ return $this->currentTransitionTicks; }

	public function getEaseType() : CameraSetInstructionEaseType{ return $this->easeType; }

	public function getClockName() : string{ return $this->clockName; }

	public function getLocalTransitionTicks() : int{ return $this->localTransitionTicks; }

	public function getNoiseName() : string{ return $this->noiseName; }

	public function getNoiseAlignment() : NoiseAlignment{ return $this->noiseAlignment; }
}
