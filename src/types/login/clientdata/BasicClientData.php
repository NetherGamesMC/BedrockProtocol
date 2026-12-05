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

namespace pocketmine\network\mcpe\protocol\types\login\clientdata;

use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;
use function base64_decode;
use function is_int;
use function is_numeric;
use function is_string;

final class BasicClientData{
	public const DEFAULT_RESOURCE_PATCH = '{"geometry":{"default":"geometry.humanoid.custom"}}';

	public function __construct(
		public readonly int $clientRandomId,
		public readonly string $serverAddress,
		public readonly string $skinId,
		public readonly string $skinData
	){}

	/**
	 * @param mixed[] $claims
	 * @phpstan-param array<mixed> $claims
	 * @throws \InvalidArgumentException if a required claim is missing or malformed
	 */
	public static function fromClaims(array $claims) : self{
		$clientRandomId = $claims["ClientRandomId"] ?? throw new \InvalidArgumentException("Missing ClientRandomId");
		if(is_string($clientRandomId) && is_numeric($clientRandomId) && (string) (int) $clientRandomId === $clientRandomId){
			$clientRandomId = (int) $clientRandomId;
		}
		if(!is_int($clientRandomId)){
			throw new \InvalidArgumentException("ClientRandomId must be an integer");
		}

		$serverAddress = $claims["ServerAddress"] ?? "";
		if(!is_string($serverAddress)){
			throw new \InvalidArgumentException("ServerAddress must be a string");
		}

		$skinId = $claims["SkinId"] ?? throw new \InvalidArgumentException("Missing SkinId");
		if(!is_string($skinId)){
			throw new \InvalidArgumentException("SkinId must be a string");
		}

		$skinB64 = $claims["SkinData"] ?? throw new \InvalidArgumentException("Missing SkinData");
		if(!is_string($skinB64) || ($skinData = base64_decode($skinB64, true)) === false){
			throw new \InvalidArgumentException("SkinData is not valid base64");
		}

		return new self($clientRandomId, $serverAddress, $skinId, $skinData);
	}

	/**
	 * @throws \InvalidArgumentException if the skin is not a size 0.15.10 sends
	 */
	public function toSkinData() : SkinData{
		return new SkinData(
			$this->skinId,
			"",
			self::DEFAULT_RESOURCE_PATCH,
			SkinImage::fromLegacy($this->skinData)
		);
	}
}
