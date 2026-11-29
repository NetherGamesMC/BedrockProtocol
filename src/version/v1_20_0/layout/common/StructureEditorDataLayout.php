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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\StructureEditorData;
use pocketmine\network\mcpe\protocol\types\StructureSettings;

/**
 * @phpstan-extends TypeLayout<StructureEditorData>
 */
class StructureEditorDataLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : StructureEditorData{
		$data = new StructureEditorData();
		$data->structureName = $d->string($source->structureName);
		$data->structureDataField = $d->string($source->structureDataField);
		$data->includePlayers = $d->bool($source->includePlayers);
		$data->showBoundingBox = $d->bool($source->showBoundingBox);
		$data->structureBlockType = $d->signedVarInt($source->structureBlockType);
		$data->structureSettings = $d->object($source->structureSettings, $d->getLayouts()->structureSettings);
		$data->structureRedstoneSaveMode = $d->signedVarInt($source->structureRedstoneSaveMode);

		return $data;
	}

	protected function createBlank() : StructureEditorData{
		$data = new StructureEditorData();
		$data->structureName = '';
		$data->filteredStructureName = null;
		$data->structureDataField = '';
		$data->includePlayers = false;
		$data->showBoundingBox = false;
		$data->structureBlockType = 0;
		$data->structureSettings = new StructureSettings();
		$data->structureRedstoneSaveMode = 0;
		return $data;
	}
}
