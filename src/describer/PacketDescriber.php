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

namespace pocketmine\network\mcpe\protocol\describer;

use pocketmine\color\Color;
use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\network\mcpe\protocol\layout\CommonLayouts;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\layout\VariantLayout;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use Ramsey\Uuid\UuidInterface;

interface PacketDescriber{

	public function unsignedByte(?int $value) : int;

	public function signedByte(?int $value) : int;

	public function unsignedShortLE(?int $value) : int;

	public function signedShortLE(?int $value) : int;

	public function unsignedIntLE(?int $value) : int;

	public function signedIntLE(?int $value) : int;

	public function unsignedVarInt(?int $value) : int;

	public function unsignedLongLE(?int $value) : int;

	public function signedLongLE(?int $value) : int;

	public function unsignedIntBE(?int $value) : int;

	public function signedVarInt(?int $value) : int;

	public function unsignedVarLong(?int $value) : int;

	public function signedVarLong(?int $value) : int;

	public function floatLE(?float $value) : float;

	public function doubleLE(?float $value) : float;

	public function bool(?bool $value) : bool;

	public function byteArray(?string $value, int $length) : string;

	/**
	 * @phpstan-param (\Closure(PacketDescriber, int|null) : int)|null $length
	 */
	public function string(?string $value, ?\Closure $length = null, int $max = PHP_INT_MAX) : string;

	/**
	 * @phpstan-template T
	 * @phpstan-param list<T>|null $items
	 * @phpstan-param \Closure(PacketDescriber, T|null) : T $describeItem
	 * @phpstan-param (\Closure(PacketDescriber, int|null) : int)|null $count the count prefix of this call, if not an unsigned VarInt
	 * @phpstan-return list<T>
	 */
	public function list(?array $items, \Closure $describeItem, ?\Closure $count = null, int $max = PHP_INT_MAX, int $minItemSize = 1) : array;

	/**
	 * @phpstan-template TKey of int|string
	 * @phpstan-template TValue
	 * @phpstan-param array<TKey, TValue>|null $items
	 * @phpstan-param \Closure(PacketDescriber, TKey|null) : TKey $describeKey
	 * @phpstan-param \Closure(PacketDescriber, TValue|null) : TValue $describeValue
	 * @phpstan-param (\Closure(PacketDescriber, int|null) : int)|null $count the count prefix of this call, if not an unsigned VarInt
	 * @phpstan-return array<TKey, TValue>
	 */
	public function map(?array $items, \Closure $describeKey, \Closure $describeValue, ?\Closure $count = null, int $max = PHP_INT_MAX, int $minItemSize = 2) : array;

	/**
	 * @phpstan-template T
	 * @phpstan-param T|null $value
	 * @phpstan-param \Closure(PacketDescriber, T|null) : T $describe
	 * @phpstan-return T|null
	 */
	public function optional(mixed $value, \Closure $describe) : mixed;

	/**
	 * @phpstan-template T
	 * @phpstan-param T|null $value
	 * @phpstan-param \Closure(PacketDescriber, T|null) : T $describe
	 * @phpstan-return T|null
	 */
	public function doubleOptional(mixed $value, \Closure $describe) : mixed;

	public function dummyOptional() : void;

	/**
	 * @phpstan-template T of object
	 * @phpstan-param T|null $value
	 * @phpstan-param TypeLayout<T> $layout
	 * @phpstan-return T
	 */
	public function object(?object $value, TypeLayout $layout) : object;

	/**
	 * @phpstan-template T of object
	 * @phpstan-param T|null $value
	 * @phpstan-param VariantLayout<T> $layout
	 * @phpstan-return T
	 */
	public function variant(?object $value, VariantLayout $layout) : object;

	/**
	 * @phpstan-template T of object
	 * @phpstan-param T|null $value
	 * @phpstan-param VariantLayout<T> $layout
	 * @phpstan-return T|null
	 */
	public function nullableVariant(?object $value, VariantLayout $layout) : ?object;

	/**
	 * @phpstan-template TValue
	 * @phpstan-template TWire
	 * @phpstan-param TValue|null $value
	 * @phpstan-param \Closure(PacketDescriber, TWire|null) : TWire $describe
	 * @phpstan-param \Closure(TWire) : TValue $fromWire
	 * @phpstan-param \Closure(TValue) : TWire $toWire
	 * @phpstan-return TValue
	 */
	public function mapped(mixed $value, \Closure $describe, \Closure $fromWire, \Closure $toWire) : mixed;

	/**
	 * @phpstan-param CacheableNbt<CompoundTag>|null $value
	 * @phpstan-return CacheableNbt<CompoundTag>
	 */
	public function compoundNbt(?CacheableNbt $value) : CacheableNbt;

	public function headlessNbt(?Tag $value) : Tag;

	public function bitSet(?BitSet $value, int $length) : BitSet;

	public function color(?Color $value) : Color;

	public function colorRgbaBE(?Color $value) : Color;

	public function colorRgbaFlippedVarInt(?Color $value) : Color;

	public function vector3(?Vector3 $value) : Vector3;

	public function vector2(?Vector2 $value) : Vector2;

	public function blockPosition(?BlockPosition $value, bool $signedY = true) : BlockPosition;

	public function actorUniqueId(?int $value) : int;

	public function actorRuntimeId(?int $value) : int;

	public function uuid(?UuidInterface $value) : UuidInterface;

	public function rotationByte(?float $value) : float;

	public function getLayouts() : CommonLayouts;
}
