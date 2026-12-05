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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10;

use pocketmine\network\mcpe\protocol\layout\attribute\DeclaresConnection;
use pocketmine\network\mcpe\protocol\layout\attribute\DeclaresRakNetVersions;
use pocketmine\network\mcpe\protocol\layout\attribute\ProtocolVersion;
use pocketmine\network\mcpe\protocol\layout\connection\BatchEnvelope;
use pocketmine\network\mcpe\protocol\layout\connection\CipherSuite;
use pocketmine\network\mcpe\protocol\layout\connection\CompressionFormat;
use pocketmine\network\mcpe\protocol\layout\connection\HandshakeFormat;
use pocketmine\network\mcpe\protocol\layout\ProtocolDeclaration;

#[DeclaresConnection(BatchEnvelope::LENGTH_PREFIXED, CompressionFormat::ZLIB, CipherSuite::AES_CFB8, HandshakeFormat::RAW_KEY)]
#[DeclaresRakNetVersions(8)]
#[ProtocolVersion(key: "0.15.10", network: 84, game: "0.15.10")]
final class V0_15_10 extends ProtocolDeclaration{}
