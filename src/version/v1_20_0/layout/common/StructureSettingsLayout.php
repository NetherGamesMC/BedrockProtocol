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

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\StructureSettings;

/**
 * @phpstan-extends TypeLayout<StructureSettings>
 */
class StructureSettingsLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : StructureSettings{
		$settings = new StructureSettings();
		$settings->paletteName = $d->string($source->paletteName);
		$settings->ignoreEntities = $d->bool($source->ignoreEntities);
		$settings->ignoreBlocks = $d->bool($source->ignoreBlocks);
		$settings->allowNonTickingChunks = $d->bool($source->allowNonTickingChunks);
		$settings->dimensions = $this->describePosition($d, $source->dimensions);
		$settings->offset = $this->describePosition($d, $source->offset);
		$settings->lastTouchedByPlayerID = $d->actorUniqueId($source->lastTouchedByPlayerID);
		$settings->rotation = $d->unsignedByte($source->rotation);
		$settings->mirror = $d->unsignedByte($source->mirror);
		$settings->animationMode = $d->unsignedByte($source->animationMode);
		$settings->animationSeconds = $d->floatLE($source->animationSeconds);
		$settings->integrityValue = $d->floatLE($source->integrityValue);
		$settings->integritySeed = $d->unsignedIntLE($source->integritySeed);
		$settings->pivot = $d->vector3($source->pivot);

		return $settings;
	}

	protected function describePosition(PacketDescriber $d, BlockPosition $position) : BlockPosition{
		return $d->blockPosition($position, false);
	}

	protected function createBlank() : StructureSettings{
		$settings = new StructureSettings();
		$settings->paletteName = '';
		$settings->ignoreEntities = false;
		$settings->ignoreBlocks = false;
		$settings->allowNonTickingChunks = false;
		$settings->dimensions = new BlockPosition(0, 0, 0);
		$settings->offset = new BlockPosition(0, 0, 0);
		$settings->lastTouchedByPlayerID = 0;
		$settings->rotation = 0;
		$settings->mirror = 0;
		$settings->animationMode = 0;
		$settings->animationSeconds = 0.0;
		$settings->integrityValue = 0.0;
		$settings->integritySeed = 0;
		$settings->pivot = new Vector3(0, 0, 0);
		return $settings;
	}
}
