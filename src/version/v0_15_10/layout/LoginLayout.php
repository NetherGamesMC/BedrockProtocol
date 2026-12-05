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

namespace pocketmine\network\mcpe\protocol\version\v0_15_10\layout;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\LoginPacket;
use pocketmine\network\mcpe\protocol\Packet;
use function strlen;
use function zlib_decode;
use function zlib_encode;
use const ZLIB_ENCODING_DEFLATE;

/**
 * @phpstan-extends PacketLayout<LoginPacket>
 */
#[DescribesPacket(LoginPacket::class, id: LoginPacket::NETWORK_ID)]
final class LoginLayout extends PacketLayout{

	private const MAX_CONNECTION_REQUEST_SIZE = 4 * 1024 * 1024;

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->protocol = $d->unsignedIntBE($p->protocol ?? null);
		[$p->authInfoJson, $p->clientDataJwt] = $d->mapped(
			isset($p->authInfoJson, $p->clientDataJwt) ? [$p->authInfoJson, $p->clientDataJwt] : null,
			self::describeCompressedRequest(...),
			self::decodeCompressedRequest(...),
			self::encodeCompressedRequest(...)
		);
	}

	private static function describeCompressedRequest(PacketDescriber $d, ?string $compressed) : string{
		return $d->string($compressed, self::describeLength(...));
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedIntBE($length);
	}

	/**
	 * @return string[]
	 * @phpstan-return array{string, string}
	 */
	private static function decodeCompressedRequest(string $compressed) : array{
		$request = @zlib_decode($compressed, self::MAX_CONNECTION_REQUEST_SIZE);
		if($request === false){
			throw new InvalidPacketDataException("Failed to decompress the connection request");
		}
		$in = new ByteBufferReader($request);
		$authInfoJson = $in->readByteArray(LE::readUnsignedInt($in));
		$clientDataJwt = $in->readByteArray(LE::readUnsignedInt($in));
		return [$authInfoJson, $clientDataJwt];
	}

	/**
	 * @param string[] $strings
	 * @phpstan-param array{string, string} $strings
	 */
	private static function encodeCompressedRequest(array $strings) : string{
		$out = new ByteBufferWriter();
		foreach($strings as $string){
			LE::writeUnsignedInt($out, strlen($string));
			$out->writeByteArray($string);
		}
		$compressed = zlib_encode($out->getData(), ZLIB_ENCODING_DEFLATE);
		if($compressed === false){
			throw new \RuntimeException("Failed to compress the connection request");
		}
		return $compressed;
	}
}
