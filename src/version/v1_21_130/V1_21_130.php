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

namespace pocketmine\network\mcpe\protocol\version\v1_21_130;

use pocketmine\network\mcpe\protocol\layout\attribute\ProtocolVersion;
use pocketmine\network\mcpe\protocol\layout\ProtocolDeclaration;
use pocketmine\network\mcpe\protocol\version\v1_21_124\V1_21_124;

#[ProtocolVersion(key: "1.21.130", network: 898, game: "1.21.130", extends: V1_21_124::class)]
final class V1_21_130 extends ProtocolDeclaration{}
