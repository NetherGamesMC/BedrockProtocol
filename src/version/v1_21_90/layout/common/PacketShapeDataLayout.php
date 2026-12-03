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

namespace pocketmine\network\mcpe\protocol\version\v1_21_90\layout\common;

use pocketmine\color\Color;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\shape\PacketShapeData;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeArrowPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeBoxPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeCircleOrSpherePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeLinePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeTextPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeType;

/**
 * @phpstan-extends TypeLayout<PacketShapeData>
 */
class PacketShapeDataLayout extends TypeLayout{
	protected static function describeType(PacketDescriber $d, ?PrimitiveShapeType $type) : PrimitiveShapeType{
		return PrimitiveShapeType::fromPacket($d->unsignedByte($type?->value));
	}

	protected static function describeVector3(PacketDescriber $d, ?Vector3 $value) : Vector3{
		return $d->vector3($value);
	}

	protected static function describeFloat(PacketDescriber $d, ?float $value) : float{
		return $d->floatLE($value);
	}

	protected static function describeColor(PacketDescriber $d, ?Color $value) : Color{
		return $d->color($value);
	}

	public function describe(PacketDescriber $d, object $source) : PacketShapeData{
		$networkId = $d->unsignedVarLong($source->getNetworkId());
		$type = $d->optional($source->getType(), self::describeType(...));
		$location = $d->optional($source->getLocation(), self::describeVector3(...));
		$scale = $d->optional($source->getScale(), self::describeFloat(...));
		$rotation = $d->optional($source->getRotation(), self::describeVector3(...));
		$totalTimeLeft = $d->optional($source->getTotalTimeLeft(), self::describeFloat(...));
		$maximumRenderDistance = $this->describeMaximumRenderDistance($d, $source->getMaximumRenderDistance());
		$color = $d->optional($source->getColor(), self::describeColor(...));
		[$dimensionId, $attachedToEntityId, $payload] = $this->describeTail($d, $source, $type);

		return new PacketShapeData($networkId, $type, $location, $scale, $rotation, $totalTimeLeft, $maximumRenderDistance, $color, $dimensionId, $attachedToEntityId, $payload);
	}

	protected function describeMaximumRenderDistance(PacketDescriber $d, ?float $maximumRenderDistance) : ?float{
		return null;
	}

	/**
	 * @return array{int|null, int|null, PrimitiveShapePayload|null}
	 */
	protected function describeTail(PacketDescriber $d, PacketShapeData $source, ?PrimitiveShapeType $type) : array{
		$payload = $d->mapped(
			$source->getPayload(),
			self::describeFlatPayload(...),
			static fn(array $fields) : ?PrimitiveShapePayload => self::payloadFromFlat($type, $fields),
			self::payloadToFlat(...)
		);
		return [null, null, $payload];
	}

	protected function describePayload(PacketDescriber $d, ?PrimitiveShapePayload $payload, ?PrimitiveShapeType $type) : ?PrimitiveShapePayload{
		return $d->mapped(
			$payload,
			static fn(PacketDescriber $d, ?PrimitiveShapePayload $payload) : ?PrimitiveShapePayload => $d->nullableVariant($payload, $d->getLayouts()->primitiveShapePayload),
			static fn(?PrimitiveShapePayload $payload) : ?PrimitiveShapePayload => self::checkPayload($type, $payload),
			static fn(?PrimitiveShapePayload $payload) : ?PrimitiveShapePayload => $payload
		);
	}

	private static function checkPayload(?PrimitiveShapeType $type, ?PrimitiveShapePayload $payload) : ?PrimitiveShapePayload{
		$payloadType = $payload?->getTypeId() ?? PrimitiveShapeType::PAYLOAD_TYPE_NONE;
		if($type === null ? $payloadType !== PrimitiveShapeType::PAYLOAD_TYPE_NONE : ($payloadType !== $type->getPayloadType() && $payloadType !== PrimitiveShapeType::PAYLOAD_TYPE_NONE)){
			throw new InvalidPacketDataException("Unexpected payload type $payloadType for provided shape type " . ($type->name ?? "(not set)"));
		}
		return $payload;
	}

	/**
	 * @phpstan-param array{0: string|null, 1: Vector3|null, 2: Vector3|null, 3: float|null, 4: float|null, 5: int|null}|null $fields
	 * @phpstan-return array{0: string|null, 1: Vector3|null, 2: Vector3|null, 3: float|null, 4: float|null, 5: int|null}
	 */
	private static function describeFlatPayload(PacketDescriber $d, ?array $fields) : array{
		return [
			$d->optional($fields[0] ?? null, static fn(PacketDescriber $d, ?string $text) : string => $d->string($text)),
			$d->optional($fields[1] ?? null, self::describeVector3(...)),
			$d->optional($fields[2] ?? null, self::describeVector3(...)),
			$d->optional($fields[3] ?? null, self::describeFloat(...)),
			$d->optional($fields[4] ?? null, self::describeFloat(...)),
			$d->optional($fields[5] ?? null, static fn(PacketDescriber $d, ?int $segments) : int => $d->unsignedByte($segments)),
		];
	}

	/**
	 * @phpstan-return array{0: string|null, 1: Vector3|null, 2: Vector3|null, 3: float|null, 4: float|null, 5: int|null}
	 */
	private static function payloadToFlat(?PrimitiveShapePayload $payload) : array{
		return [
			$payload instanceof PrimitiveShapeTextPayload ? $payload->getText() : null,
			$payload instanceof PrimitiveShapeBoxPayload ? $payload->getBoxBound() : null,
			$payload instanceof PrimitiveShapeLinePayload ? $payload->getLineEndLocation() : null,
			$payload instanceof PrimitiveShapeArrowPayload ? $payload->getArrowHeadLength() : null,
			$payload instanceof PrimitiveShapeArrowPayload ? $payload->getArrowHeadRadius() : null,
			$payload instanceof PrimitiveShapeArrowPayload || $payload instanceof PrimitiveShapeCircleOrSpherePayload ? $payload->getSegments() : null,
		];
	}

	/**
	 * @phpstan-param array{0: string|null, 1: Vector3|null, 2: Vector3|null, 3: float|null, 4: float|null, 5: int|null} $fields
	 */
	private static function payloadFromFlat(?PrimitiveShapeType $type, array $fields) : ?PrimitiveShapePayload{
		[$text, $boxBound, $lineEndLocation, $arrowHeadLength, $arrowHeadRadius, $segments] = $fields;
		return match($type){
			null => null,
			PrimitiveShapeType::LINE => $lineEndLocation !== null ? new PrimitiveShapeLinePayload($lineEndLocation) : null,
			PrimitiveShapeType::BOX => $boxBound !== null ? new PrimitiveShapeBoxPayload($boxBound) : null,
			PrimitiveShapeType::SPHERE, PrimitiveShapeType::CIRCLE => $segments !== null ? new PrimitiveShapeCircleOrSpherePayload($segments) : null,
			PrimitiveShapeType::TEXT => $text !== null ? new PrimitiveShapeTextPayload($text, false, null, 0.0, true, true, true) : null,
			PrimitiveShapeType::ARROW => new PrimitiveShapeArrowPayload($lineEndLocation, $arrowHeadLength, $arrowHeadRadius, $segments),
			default => throw new InvalidPacketDataException("Unknown shape type " . $type->name),
		};
	}

	protected function createBlank() : PacketShapeData{
		return new PacketShapeData(0, null, null, null, null, null, null, null, null, null, null);
	}
}
