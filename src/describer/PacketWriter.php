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

use pmmp\encoding\BE;
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\color\Color;
use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\Tag;
use pocketmine\network\mcpe\protocol\layout\CommonLayouts;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\utils\Binary;
use Ramsey\Uuid\UuidInterface;
use function count;
use function strlen;
use function strrev;
use function substr;
use const PHP_INT_MAX;

final class PacketWriter implements PacketDescriber{
	use PacketDescriberTrait;

	public function __construct(
		private readonly CommonLayouts $layouts,
		private readonly ByteBufferWriter $out
	){}

	public function getLayouts() : CommonLayouts{ return $this->layouts; }

	public function getBuffer() : ByteBufferWriter{ return $this->out; }

	private static function missing() : \InvalidArgumentException{
		return new \InvalidArgumentException("A field was not set before writing");
	}

	public function string(?string $value, ?\Closure $length = null, int $max = PHP_INT_MAX) : string{
		$value ?? throw self::missing();
		if(strlen($value) > $max){
			throw new \InvalidArgumentException("String length " . strlen($value) . " exceeds the maximum $max");
		}
		if($length === null){
			VarInt::writeUnsignedInt($this->out, strlen($value));
		}else{
			$length($this, strlen($value));
		}
		$this->out->writeByteArray($value);
		return $value;
	}

	public function list(?array $items, \Closure $describeItem, ?\Closure $count = null, int $max = PHP_INT_MAX, int $minItemSize = 1) : array{
		$items ?? throw self::missing();
		if($count === null){
			VarInt::writeUnsignedInt($this->out, count($items));
		}else{
			$count($this, count($items));
		}
		foreach($items as $item){
			$describeItem($this, $item);
		}
		return $items;
	}

	public function map(?array $items, \Closure $describeKey, \Closure $describeValue, ?\Closure $count = null, int $max = PHP_INT_MAX, int $minItemSize = 2) : array{
		$items ?? throw self::missing();
		if($count === null){
			VarInt::writeUnsignedInt($this->out, count($items));
		}else{
			$count($this, count($items));
		}
		foreach($items as $key => $item){
			$describeKey($this, $key);
			$describeValue($this, $item);
		}
		return $items;
	}

	public function object(?object $value, TypeLayout $layout) : object{
		$value ?? throw self::missing();
		$layout->describe($this, $value);
		return $value;
	}

	public function unsignedByte(?int $value) : int{ $value ??= throw self::missing(); Byte::writeUnsigned($this->out, $value); return $value; }

	public function signedByte(?int $value) : int{ $value ??= throw self::missing(); Byte::writeSigned($this->out, $value); return $value; }

	public function unsignedShortLE(?int $value) : int{ $value ??= throw self::missing(); LE::writeUnsignedShort($this->out, $value); return $value; }

	public function signedShortLE(?int $value) : int{ $value ??= throw self::missing(); LE::writeSignedShort($this->out, $value); return $value; }

	public function unsignedIntLE(?int $value) : int{ $value ??= throw self::missing(); LE::writeUnsignedInt($this->out, $value); return $value; }

	public function signedIntLE(?int $value) : int{ $value ??= throw self::missing(); LE::writeSignedInt($this->out, $value); return $value; }

	public function unsignedVarInt(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeUnsignedInt($this->out, $value); return $value; }

	public function unsignedLongLE(?int $value) : int{ $value ??= throw self::missing(); LE::writeUnsignedLong($this->out, $value); return $value; }

	public function signedLongLE(?int $value) : int{ $value ??= throw self::missing(); LE::writeSignedLong($this->out, $value); return $value; }

	public function unsignedIntBE(?int $value) : int{ $value ??= throw self::missing(); BE::writeUnsignedInt($this->out, $value); return $value; }

	public function signedVarInt(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeSignedInt($this->out, $value); return $value; }

	public function unsignedVarLong(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeUnsignedLong($this->out, $value); return $value; }

	public function signedVarLong(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeSignedLong($this->out, $value); return $value; }

	public function floatLE(?float $value) : float{ $value ??= throw self::missing(); LE::writeFloat($this->out, $value); return $value; }

	public function doubleLE(?float $value) : float{ $value ??= throw self::missing(); LE::writeDouble($this->out, $value); return $value; }

	public function bool(?bool $value) : bool{ $value ??= throw self::missing(); Byte::writeUnsigned($this->out, $value ? 1 : 0); return $value; }

	public function byteArray(?string $value, int $length) : string{
		$value ??= throw self::missing();
		if(strlen($value) !== $length){
			throw new \InvalidArgumentException("Expected $length bytes, got " . strlen($value));
		}
		$this->out->writeByteArray($value);
		return $value;
	}

	public function dummyOptional() : void{ Byte::writeUnsigned($this->out, 1); }

	public function compoundNbt(?CacheableNbt $value) : CacheableNbt{
		$value ?? throw self::missing();
		$this->out->writeByteArray($value->getEncodedNbt());
		return $value;
	}

	public function headlessNbt(?Tag $value) : Tag{
		$value ?? throw self::missing();
		$this->out->writeByteArray((new NetworkNbtSerializer())->writeHeadless($value));
		return $value;
	}

	public function bitSet(?BitSet $value, int $length) : BitSet{
		$value ??= throw self::missing();
		$value->write($this->out, $length);
		return $value;
	}

	public function color(?Color $value) : Color{
		$value ?? throw self::missing();
		LE::writeUnsignedInt($this->out, $value->toARGB());
		return $value;
	}

	public function colorRgbaBE(?Color $value) : Color{
		$value ?? throw self::missing();
		BE::writeUnsignedInt($this->out, $value->toRGBA());
		return $value;
	}

	public function colorRgbaFlippedVarInt(?Color $value) : Color{
		$value ?? throw self::missing();
		VarInt::writeUnsignedInt($this->out, Binary::flipIntEndianness($value->toRGBA()));
		return $value;
	}

	public function vector3(?Vector3 $value) : Vector3{
		$value ?? throw self::missing();
		LE::writeFloat($this->out, $value->x);
		LE::writeFloat($this->out, $value->y);
		LE::writeFloat($this->out, $value->z);
		return $value;
	}

	public function vector2(?Vector2 $value) : Vector2{
		$value ?? throw self::missing();
		LE::writeFloat($this->out, $value->x);
		LE::writeFloat($this->out, $value->y);
		return $value;
	}

	public function blockPosition(?BlockPosition $value, bool $signedY = true) : BlockPosition{
		$value ?? throw self::missing();
		VarInt::writeSignedInt($this->out, $value->getX());
		if($signedY){
			VarInt::writeSignedInt($this->out, $value->getY());
		}else{
			VarInt::writeUnsignedInt($this->out, Binary::unsignInt($value->getY()));
		}
		VarInt::writeSignedInt($this->out, $value->getZ());
		return $value;
	}

	public function actorRuntimeId(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeUnsignedLong($this->out, $value); return $value; }

	public function uuid(?UuidInterface $value) : UuidInterface{
		$value ?? throw self::missing();
		$bytes = $value->getBytes();
		$this->out->writeByteArray(strrev(substr($bytes, 0, 8)));
		$this->out->writeByteArray(strrev(substr($bytes, 8, 8)));
		return $value;
	}

	public function rotationByte(?float $value) : float{
		$value ?? throw self::missing();
		Byte::writeUnsigned($this->out, (int) ($value / (360 / 256)));
		return $value;
	}

	public function actorUniqueId(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeSignedLong($this->out, $value); return $value; }
}
