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

namespace pocketmine\network\mcpe\protocol\version\v1_21_40\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;
use pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common\ResourcePackInfoEntryLayout as Root;
use Ramsey\Uuid\Uuid;

#[OverridesLayout(Root::class)]
class ResourcePackInfoEntryLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : ResourcePackInfoEntry{
		$packId = Uuid::fromString($d->string($source->getPackId()->toString()));
		$version = $d->string($source->getVersion());
		$sizeBytes = $d->unsignedLongLE($source->getSizeBytes());
		$encryptionKey = $d->string($source->getEncryptionKey());
		$subPackName = $d->string($source->getSubPackName());
		$contentId = $d->string($source->getContentId());
		$hasScripts = $d->bool($source->hasScripts());
		$isAddonPack = $d->bool($source->isAddonPack());
		$isRtxCapable = $d->bool($source->isRtxCapable());
		$cdnUrl = $d->string($source->getCdnUrl());

		return new ResourcePackInfoEntry($packId, $version, $sizeBytes, $encryptionKey, $subPackName, $contentId, $hasScripts, $isAddonPack, $isRtxCapable, $cdnUrl);
	}
}
