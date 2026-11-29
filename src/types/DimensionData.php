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

use pocketmine\network\mcpe\protocol\ProtocolInfo;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

/**
 * Spec name: DimensionDefinition
 */
final class DimensionData{

	/** Default used when the value is not available (protocols older than 1.26.60) */
	public const DEFAULT_CLOUD_HEIGHT = 128;

	/** >= ProtocolInfo::PROTOCOL_1_26_40 (nil UUID for older protocols) */
	private UuidInterface $packId;

	public function __construct(
		private int $minimumY,
		private int $heightRange,
		private int $generator,
		private int $dimensionType,
		?UuidInterface $packId = null,
		/** >= ProtocolInfo::PROTOCOL_1_26_50 */
		private string $defaultBiome = "",
		/** >= ProtocolInfo::PROTOCOL_1_26_60 */
		private int $cloudHeight = self::DEFAULT_CLOUD_HEIGHT,
		/** >= ProtocolInfo::PROTOCOL_1_26_60 */
		private bool $renderClouds = true
	){
		$this->packId = $packId ?? Uuid::fromString(Uuid::NIL);
	}

	public function getMinimumY() : int{ return $this->minimumY; }

	public function getHeightRange() : int{ return $this->heightRange; }

	/**
	 * Maximum height (exclusive), as sent to protocols older than 1.26.50.
	 */
	public function getMaxHeight() : int{ return $this->minimumY + $this->heightRange; }

	/**
	 * Minimum height, as sent to protocols older than 1.26.50.
	 */
	public function getMinHeight() : int{ return $this->minimumY; }

	public function getGenerator() : int{ return $this->generator; }

	public function getDimensionType() : int{ return $this->dimensionType; }

	public function getPackId() : UuidInterface{ return $this->packId; }

	public function getDefaultBiome() : string{ return $this->defaultBiome; }

	/** >= ProtocolInfo::PROTOCOL_1_26_60 */
	public function getCloudHeight() : int{ return $this->cloudHeight; }

	/** >= ProtocolInfo::PROTOCOL_1_26_60 */
	public function isRenderClouds() : bool{ return $this->renderClouds; }
}
