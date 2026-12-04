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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\StructureEditorData;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\StructureEditorDataLayout as Root;

#[OverridesLayout(Root::class)]
class StructureEditorDataLayout extends Root{
	private static function describeName(PacketDescriber $d, ?string $name) : string{
		return $d->string($name);
	}

	public function describe(PacketDescriber $d, object $source) : StructureEditorData{
		$data = new StructureEditorData();
		$data->structureName = $d->string($source->structureName);
		$data->filteredStructureName = $d->optional($source->filteredStructureName, self::describeName(...));
		$data->structureDataField = $d->string($source->structureDataField);
		$data->includePlayers = $d->bool($source->includePlayers);
		$data->showBoundingBox = $d->bool($source->showBoundingBox);
		$data->structureBlockType = $d->signedVarInt($source->structureBlockType);
		$data->structureSettings = $d->object($source->structureSettings, $d->getLayouts()->structureSettings);
		$data->structureRedstoneSaveMode = $d->unsignedByte($source->structureRedstoneSaveMode);

		return $data;
	}
}
