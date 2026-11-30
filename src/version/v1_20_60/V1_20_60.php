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

namespace pocketmine\network\mcpe\protocol\version\v1_20_60;

use pocketmine\network\mcpe\protocol\layout\attribute\DeclaresConnection;
use pocketmine\network\mcpe\protocol\layout\attribute\ProtocolVersion;
use pocketmine\network\mcpe\protocol\layout\connection\BatchEnvelope;
use pocketmine\network\mcpe\protocol\layout\connection\CipherSuite;
use pocketmine\network\mcpe\protocol\layout\connection\CompressionFormat;
use pocketmine\network\mcpe\protocol\layout\connection\HandshakeFormat;
use pocketmine\network\mcpe\protocol\layout\ProtocolDeclaration;
use pocketmine\network\mcpe\protocol\version\v1_20_50\V1_20_50;

#[DeclaresConnection(BatchEnvelope::ALGORITHM_ID, CompressionFormat::RAW_DEFLATE, CipherSuite::AES_CTR, HandshakeFormat::SIGNED_TOKEN)]
#[ProtocolVersion(key: "1.20.60", network: 649, game: "1.20.60", extends: V1_20_50::class)]
final class V1_20_60 extends ProtocolDeclaration{}
