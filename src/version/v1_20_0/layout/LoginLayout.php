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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\LoginPacket;
use pocketmine\network\mcpe\protocol\Packet;
use function strlen;

/**
 * @phpstan-extends PacketLayout<LoginPacket>
 */
#[DescribesPacket(LoginPacket::class, id: LoginPacket::NETWORK_ID)]
class LoginLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->protocol = $d->unsignedIntBE($p->protocol ?? null);
		[$p->authInfoJson, $p->clientDataJwt] = $d->mapped(
			isset($p->authInfoJson, $p->clientDataJwt) ? [$p->authInfoJson, $p->clientDataJwt] : null,
			static fn(PacketDescriber $d, ?string $request) : string => $d->string($request),
			self::decodeConnectionRequest(...),
			self::encodeConnectionRequest(...)
		);
	}

	/**
	 * @return string[]
	 * @phpstan-return array{string, string}
	 */
	private static function decodeConnectionRequest(string $binary) : array{
		$in = new ByteBufferReader($binary);

		$authInfoJson = $in->readByteArray(LE::readUnsignedInt($in));
		$clientDataJwt = $in->readByteArray(LE::readUnsignedInt($in));
		return [$authInfoJson, $clientDataJwt];
	}

	/**
	 * @param string[] $strings
	 * @phpstan-param array{string, string} $strings
	 */
	private static function encodeConnectionRequest(array $strings) : string{
		$out = new ByteBufferWriter();
		foreach($strings as $string){
			LE::writeUnsignedInt($out, strlen($string));
			$out->writeByteArray($string);
		}
		return $out->getData();
	}
}
