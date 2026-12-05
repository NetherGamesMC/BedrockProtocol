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
use pocketmine\nbt\LittleEndianNbtSerializer;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\layout\CommonLayouts;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\entity\BlockPosMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\ByteMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\FloatMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\IntMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\ItemStackMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\LongMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\ShortMetadataProperty;
use pocketmine\network\mcpe\protocol\types\entity\StringMetadataProperty;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\utils\Binary;
use Ramsey\Uuid\UuidInterface;
use function count;
use function strlen;
use function strrev;
use function substr;
use const PHP_INT_MAX;

final class PacketWriter implements PacketDescriber{
	use PacketDescriberTrait;

	private const METADATA_END = 0x7f;
	private const METADATA_ITEM = 5;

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

	public function unsignedShortBE(?int $value) : int{ $value ??= throw self::missing(); BE::writeUnsignedShort($this->out, $value); return $value; }

	public function signedShortBE(?int $value) : int{ $value ??= throw self::missing(); BE::writeSignedShort($this->out, $value); return $value; }

	public function signedIntBE(?int $value) : int{ $value ??= throw self::missing(); BE::writeSignedInt($this->out, $value); return $value; }

	public function signedLongBE(?int $value) : int{ $value ??= throw self::missing(); BE::writeSignedLong($this->out, $value); return $value; }

	public function floatBE(?float $value) : float{ $value ??= throw self::missing(); BE::writeFloat($this->out, $value); return $value; }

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

	public function blockPositionBE(?BlockPosition $value) : BlockPosition{
		$value ?? throw self::missing();
		BE::writeSignedInt($this->out, $value->getX());
		BE::writeSignedInt($this->out, $value->getY());
		BE::writeSignedInt($this->out, $value->getZ());
		return $value;
	}

	public function vector3BE(?Vector3 $value) : Vector3{
		$value ?? throw self::missing();
		BE::writeFloat($this->out, $value->x);
		BE::writeFloat($this->out, $value->y);
		BE::writeFloat($this->out, $value->z);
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

	public function shortIdItemStack(?ItemStack $value) : ItemStack{
		$value ?? throw self::missing();
		if($value->isNull()){
			BE::writeSignedShort($this->out, 0);
			return $value;
		}
		$extra = $value->getRawExtraData();
		BE::writeSignedShort($this->out, $value->getId());
		Byte::writeUnsigned($this->out, $value->getCount());
		BE::writeUnsignedShort($this->out, $value->getMeta() & 0xffff);
		LE::writeUnsignedShort($this->out, strlen($extra));
		$this->out->writeByteArray($extra);
		return $value;
	}

	public function packedEntityMetadata(?array $value) : array{
		$value ?? throw self::missing();
		foreach($value as $key => $property){
			if($key < 0 || $key > 0x1f){
				throw new \InvalidArgumentException("Packed entity metadata only has 32 keys, got $key");
			}
			Byte::writeUnsigned($this->out, (($property instanceof ItemStackMetadataProperty ? self::METADATA_ITEM : $property->getTypeId()) << 5) | $key);
			match(true){
				$property instanceof ByteMetadataProperty => Byte::writeUnsigned($this->out, $property->getValue() & 0xff),
				$property instanceof ShortMetadataProperty => LE::writeSignedShort($this->out, $property->getValue()),
				$property instanceof IntMetadataProperty => LE::writeSignedInt($this->out, $property->getValue()),
				$property instanceof FloatMetadataProperty => LE::writeFloat($this->out, $property->getValue()),
				$property instanceof StringMetadataProperty => $this->string($property->getValue(), self::describeShortLE(...)),
				$property instanceof BlockPosMetadataProperty => $this->metadataPosition($property->getValue()),
				$property instanceof LongMetadataProperty => LE::writeSignedLong($this->out, $property->getValue()),
				$property instanceof ItemStackMetadataProperty => $this->metadataItem($property->getValue()),
				default => throw new \InvalidArgumentException("Packed entity metadata cannot hold " . $property::class),
			};
		}
		Byte::writeUnsigned($this->out, self::METADATA_END);
		return $value;
	}

	private function metadataItem(ItemStack $item) : void{
		$extra = $item->getRawExtraData();
		LE::writeSignedShort($this->out, $item->getId());
		Byte::writeUnsigned($this->out, $item->getCount());
		LE::writeUnsignedShort($this->out, $item->getMeta() & 0xffff);
		if($item->isNull()){
			if($extra !== ""){
				throw new \InvalidArgumentException("An empty item has no data");
			}
			return;
		}
		LE::writeUnsignedShort($this->out, strlen($extra));
		$this->out->writeByteArray($extra);
	}

	private function metadataPosition(BlockPosition $position) : void{
		LE::writeSignedInt($this->out, $position->getX());
		LE::writeSignedInt($this->out, $position->getY());
		LE::writeSignedInt($this->out, $position->getZ());
	}

	private static function describeShortLE(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortLE($length);
	}

	public function framedObject(?object $value, TypeLayout $layout, \Closure $length) : object{
		$value ?? throw self::missing();
		$frame = new ByteBufferWriter();
		$layout->describe(new self($this->layouts, $frame), $value);
		$bytes = $frame->getData();
		$length($this, strlen($bytes));
		$this->out->writeByteArray($bytes);
		return $value;
	}

	/**
	 * @phpstan-param CacheableNbt<CompoundTag>|null $value
	 * @phpstan-return CacheableNbt<CompoundTag>
	 */
	public function littleEndianCompoundNbt(?CacheableNbt $value) : CacheableNbt{
		$value ?? throw self::missing();
		$this->out->writeByteArray((new LittleEndianNbtSerializer())->write(new TreeRoot($value->getRoot())));
		return $value;
	}

	public function uuidBE(?UuidInterface $value) : UuidInterface{ $value ?? throw self::missing(); $this->out->writeByteArray($value->getBytes()); return $value; }

	public function rotationByte(?float $value) : float{
		$value ?? throw self::missing();
		Byte::writeUnsigned($this->out, (int) ($value / (360 / 256)));
		return $value;
	}

	public function actorUniqueId(?int $value) : int{ $value ??= throw self::missing(); VarInt::writeSignedLong($this->out, $value); return $value; }
}
