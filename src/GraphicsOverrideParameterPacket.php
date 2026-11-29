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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\GraphicsOverrideParameterType;
use pocketmine\network\mcpe\protocol\types\ParameterKeyframeValue;

#[DescribedFields]
class GraphicsOverrideParameterPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::GRAPHICS_OVERRIDE_PARAMETER_PACKET;

	/**
	 * @var ParameterKeyframeValue[]
	 * @phpstan-var list<ParameterKeyframeValue>
	 */
	public array $values = [];
	public ?float $unknownFloat;
	public ?Vector3 $unknownVector3;
	public string $biomeIdentifier;
	public ?string $playerIdentifier;
	public GraphicsOverrideParameterType $parameterType;
	public bool $reset;

	/**
	 * @generate-create-func
	 * @param ParameterKeyframeValue[] $values
	 * @phpstan-param list<ParameterKeyframeValue> $values
	 */
	public static function create(
		array $values,
		?float $unknownFloat,
		?Vector3 $unknownVector3,
		string $biomeIdentifier,
		?string $playerIdentifier,
		GraphicsOverrideParameterType $parameterType,
		bool $reset,
	) : self{
		$result = new self;
		$result->values = $values;
		$result->unknownFloat = $unknownFloat;
		$result->unknownVector3 = $unknownVector3;
		$result->biomeIdentifier = $biomeIdentifier;
		$result->playerIdentifier = $playerIdentifier;
		$result->parameterType = $parameterType;
		$result->reset = $reset;
		return $result;
	}

	/**
	 * @return ParameterKeyframeValue[]
	 */
	public function getValues() : array{ return $this->values; }

	public function getUnknownFloat() : ?float{ return $this->unknownFloat; }

	public function getUnknownVector3() : ?Vector3{ return $this->unknownVector3; }

	public function getBiomeIdentifier() : string{ return $this->biomeIdentifier; }

	public function getPlayerIdentifier() : ?string{ return $this->playerIdentifier; }

	public function getParameterType() : GraphicsOverrideParameterType{ return $this->parameterType; }

	public function isReset() : bool{ return $this->reset; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleGraphicsOverrideParameter($this);
	}
}
