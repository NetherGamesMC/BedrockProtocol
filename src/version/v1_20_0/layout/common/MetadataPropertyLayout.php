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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\types\entity\BlockPosMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\ByteMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\CompoundTagMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\FloatMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\IntMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\LongMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\MetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\ShortMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\StringMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\Vec3MetadataProperty;

#[Variants(MetadataProperty::class, MetadataPropertyLayout::VARIANTS)]
final class MetadataPropertyLayout{

	public const VARIANTS = [
		ByteMetadataProperty::ID => [ByteMetadataProperty::class, ByteMetadataPropertyLayout::class],
		ShortMetadataProperty::ID => [ShortMetadataProperty::class, ShortMetadataPropertyLayout::class],
		IntMetadataProperty::ID => [IntMetadataProperty::class, IntMetadataPropertyLayout::class],
		FloatMetadataProperty::ID => [FloatMetadataProperty::class, FloatMetadataPropertyLayout::class],
		StringMetadataProperty::ID => [StringMetadataProperty::class, StringMetadataPropertyLayout::class],
		CompoundTagMetadataProperty::ID => [CompoundTagMetadataProperty::class, CompoundTagMetadataPropertyLayout::class],
		BlockPosMetadataProperty::ID => [BlockPosMetadataProperty::class, BlockPosMetadataPropertyLayout::class],
		LongMetadataProperty::ID => [LongMetadataProperty::class, LongMetadataPropertyLayout::class],
		Vec3MetadataProperty::ID => [Vec3MetadataProperty::class, Vec3MetadataPropertyLayout::class],
	];
}
