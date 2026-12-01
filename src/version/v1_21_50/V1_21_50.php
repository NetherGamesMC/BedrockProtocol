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

namespace pocketmine\network\mcpe\protocol\version\v1_21_50;

use pocketmine\network\mcpe\protocol\layout\attribute\ProtocolVersion;
use pocketmine\network\mcpe\protocol\layout\ProtocolDeclaration;
use pocketmine\network\mcpe\protocol\version\v1_21_40\V1_21_40;

#[ProtocolVersion(key: "1.21.50", network: 766, game: "1.21.50", extends: V1_21_40::class)]
final class V1_21_50 extends ProtocolDeclaration{}
