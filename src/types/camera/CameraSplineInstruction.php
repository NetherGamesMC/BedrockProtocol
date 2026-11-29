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
use pocketmine\network\mcpe\protocol\ProtocolInfo;

final class CameraSplineInstruction{

	/**
	 * @param Vector3[] $curve
	 * @phpstan-param list<Vector3> $curve
	 * @param CameraProgressOption[] $progressKeyFrames
	 * @phpstan-param list<CameraProgressOption> $progressKeyFrames
	 * @param CameraRotationOption[] $rotationOptions
	 * @phpstan-param list<CameraRotationOption> $rotationOptions
	 */
	public function __construct(
		private float $totalTime,
		private CameraSetInstructionEaseType $easeType,
		private array $curve,
		private array $progressKeyFrames,
		private array $rotationOptions,
		/** >= ProtocolInfo::PROTOCOL_1_26_0 */
		private string $splineIdentifier,
		/** >= ProtocolInfo::PROTOCOL_1_26_0 */
		private bool $loadFromJson
	){}

	public function getTotalTime() : float{ return $this->totalTime; }

	public function getEaseType() : CameraSetInstructionEaseType{ return $this->easeType; }

	/**
	 * @return Vector3[]
	 * @phpstan-return list<Vector3>
	 */
	public function getCurve() : array{ return $this->curve; }

	/**
	 * @return CameraProgressOption[]
	 * @phpstan-return list<CameraProgressOption>
	 */
	public function getProgressKeyFrames() : array{ return $this->progressKeyFrames; }

	/**
	 * @return CameraRotationOption[]
	 * @phpstan-return list<CameraRotationOption>
	 */
	public function getRotationOptions() : array{ return $this->rotationOptions; }

	public function getSplineIdentifier() : string{ return $this->splineIdentifier; }

	public function isLoadFromJson() : bool{ return $this->loadFromJson; }
}
