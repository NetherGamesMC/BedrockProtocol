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

namespace pocketmine\network\mcpe\protocol\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;

trait DescribesLegacyTrustedSkinFlag{

	protected function describeTrustedSkinFlag(PacketDescriber $d, SkinData $skin) : void{
		if(!$d->bool($skin->getTrustedSkinFlag() !== SkinData::TRUSTED_SKIN_FALSE)){
			$skin->setTrustedSkinFlag(SkinData::TRUSTED_SKIN_FALSE);
		}
	}
}
