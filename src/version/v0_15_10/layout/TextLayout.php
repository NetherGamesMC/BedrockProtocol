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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\TextPacket;
use function array_search;

/**
 * @phpstan-extends PacketLayout<TextPacket>
 */
#[DescribesPacket(TextPacket::class, id: 0x07)]
final class TextLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		[$p->type, $p->needsTranslation] = $d->mapped(
			isset($p->type) ? [$p->type, $p->needsTranslation] : null,
			self::describeType(...),
			self::decodeType(...),
			self::encodeType(...)
		);
		if($p->type === TextPacket::TYPE_POPUP || $p->type === TextPacket::TYPE_CHAT){
			$p->sourceName = $d->string($p->sourceName, self::describeLength(...));
		}
		$p->message = $d->string($p->message ?? null, self::describeLength(...));
		if($p->type === TextPacket::TYPE_TRANSLATION){
			$p->parameters = $d->list($p->parameters, self::describeParameter(...), self::describeCount(...), 255, 2);
		}
	}

	private static function describeLength(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortBE($length);
	}

	private const TYPES = [
		0 => TextPacket::TYPE_RAW,
		1 => TextPacket::TYPE_CHAT,
		2 => TextPacket::TYPE_TRANSLATION,
		3 => TextPacket::TYPE_POPUP,
		4 => TextPacket::TYPE_TIP,
		5 => TextPacket::TYPE_SYSTEM,
	];

	private static function describeType(PacketDescriber $d, ?int $number) : int{
		return $d->unsignedByte($number);
	}

	/**
	 * @return array{int, bool} the type, and whether the message needs translation, which only a translation does
	 */
	private static function decodeType(int $number) : array{
		$type = self::TYPES[$number] ?? throw new InvalidPacketDataException("Unknown text type $number");
		return [$type, $type === TextPacket::TYPE_TRANSLATION];
	}

	/**
	 * @param array{int, bool} $type
	 */
	private static function encodeType(array $type) : int{
		$number = array_search($type[0], self::TYPES, true);
		if($number === false){
			throw new InvalidPacketDataException("Text type $type[0] does not exist in this protocol");
		}
		return $number;
	}

	private static function describeParameter(PacketDescriber $d, ?string $parameter) : string{
		return $d->string($parameter, self::describeLength(...));
	}

	private static function describeCount(PacketDescriber $d, ?int $count) : int{
		return $d->unsignedByte($count);
	}
}
