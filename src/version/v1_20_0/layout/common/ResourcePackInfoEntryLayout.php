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
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<ResourcePackInfoEntry>
 */
class ResourcePackInfoEntryLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ResourcePackInfoEntry{
		$packId = Uuid::fromString($d->string($source->getPackId()->toString()));
		$version = $d->string($source->getVersion());
		$sizeBytes = $d->unsignedLongLE($source->getSizeBytes());
		$encryptionKey = $d->string($source->getEncryptionKey());
		$subPackName = $d->string($source->getSubPackName());
		$contentId = $d->string($source->getContentId());
		$hasScripts = $d->bool($source->hasScripts());
		$isRtxCapable = $d->bool($source->isRtxCapable());

		return new ResourcePackInfoEntry($packId, $version, $sizeBytes, $encryptionKey, $subPackName, $contentId, $hasScripts, false, $isRtxCapable, '');
	}

	protected function createBlank() : ResourcePackInfoEntry{
		return new ResourcePackInfoEntry(Uuid::fromString('00000000-0000-0000-0000-000000000000'), '', 0);
	}
}
