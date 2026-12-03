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

namespace pocketmine\network\mcpe\protocol\version\v1_21_120\layout\common;

use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeArrowPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeBoxPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeCircleOrSpherePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeConePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeCylinderPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeEllipsoidPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeLinePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapePayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapePyramidPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeTextPayload;
use pocketmine\network\mcpe\protocol\types\shape\PrimitiveShapeType;

#[Variants(PrimitiveShapePayload::class, [
	PrimitiveShapeType::PAYLOAD_TYPE_ARROW => [PrimitiveShapeArrowPayload::class, PrimitiveShapeArrowPayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_TEXT => [PrimitiveShapeTextPayload::class, PrimitiveShapeTextPayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_BOX => [PrimitiveShapeBoxPayload::class, PrimitiveShapeBoxPayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_LINE => [PrimitiveShapeLinePayload::class, PrimitiveShapeLinePayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_CIRCLE_OR_SPHERE => [PrimitiveShapeCircleOrSpherePayload::class, PrimitiveShapeCircleOrSpherePayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_CYLINDER => [PrimitiveShapeCylinderPayload::class, PrimitiveShapeCylinderPayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_PYRAMID => [PrimitiveShapePyramidPayload::class, PrimitiveShapePyramidPayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_ELLIPSOID => [PrimitiveShapeEllipsoidPayload::class, PrimitiveShapeEllipsoidPayloadLayout::class],
	PrimitiveShapeType::PAYLOAD_TYPE_CONE => [PrimitiveShapeConePayload::class, PrimitiveShapeConePayloadLayout::class],
], nullId: PrimitiveShapeType::PAYLOAD_TYPE_NONE)]
final class PrimitiveShapePayloadLayout{

}
