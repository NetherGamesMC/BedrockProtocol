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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\GatheringJoinInfo;
use pocketmine\network\mcpe\protocol\types\PresenceInfo;
use pocketmine\network\mcpe\protocol\types\ServerJoinInformation;
use pocketmine\network\mcpe\protocol\types\StoreEntryPointInfo;
use pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common\ServerJoinInformationLayout as Root;

#[OverridesLayout(Root::class)]
class ServerJoinInformationLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : ServerJoinInformation{
		$gatheringJoinInfo = $d->optional($source->getGatheringJoinInfo(), static fn(PacketDescriber $d, ?GatheringJoinInfo $info) : GatheringJoinInfo => $d->object($info, $d->getLayouts()->gatheringJoinInfo));
		$storeEntryPointInfo = $d->optional($source->getStoreEntryPointInfo(), static fn(PacketDescriber $d, ?StoreEntryPointInfo $info) : StoreEntryPointInfo => $d->object($info, $d->getLayouts()->storeEntryPointInfo));
		$presenceInfo = $d->optional($source->getPresenceInfo(), static fn(PacketDescriber $d, ?PresenceInfo $info) : PresenceInfo => $d->object($info, $d->getLayouts()->presenceInfo));

		return new ServerJoinInformation($gatheringJoinInfo, $storeEntryPointInfo, $presenceInfo);
	}
}
