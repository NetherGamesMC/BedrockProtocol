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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\GatheringJoinInfo;
use pocketmine\network\mcpe\protocol\types\ServerJoinInformation;
use pocketmine\network\mcpe\protocol\types\StoreEntryPointInfo;

/**
 * @phpstan-extends TypeLayout<ServerJoinInformation>
 */
class ServerJoinInformationLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : ServerJoinInformation{
		$storeEntryPointInfo = null;
		$gatheringJoinInfo = $d->optional($source->getGatheringJoinInfo(), static function(PacketDescriber $d, ?GatheringJoinInfo $info) use ($source, &$storeEntryPointInfo) : GatheringJoinInfo{
			$info = $d->object($info, $d->getLayouts()->gatheringJoinInfo);
			$storeEntryPointInfo = new StoreEntryPointInfo($d->string($source->getStoreEntryPointInfo()?->getId() ?? ""), "");
			return $info;
		});

		return new ServerJoinInformation($gatheringJoinInfo, $storeEntryPointInfo, null);
	}

	protected function createBlank() : ServerJoinInformation{
		return new ServerJoinInformation(null, null, null);
	}
}
