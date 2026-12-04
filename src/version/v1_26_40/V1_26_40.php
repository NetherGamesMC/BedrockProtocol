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

namespace pocketmine\network\mcpe\protocol\version\v1_26_40;

use pocketmine\network\mcpe\protocol\layout\attribute\ProtocolVersion;
use pocketmine\network\mcpe\protocol\layout\ProtocolDeclaration;
use pocketmine\network\mcpe\protocol\version\v1_26_30\V1_26_30;

#[ProtocolVersion(key: "1.26.40", network: 2168, game: "1.26.40", extends: V1_26_30::class, legacyAlias: 2167)]
final class V1_26_40 extends ProtocolDeclaration{}
