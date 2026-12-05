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
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\color\Color;
use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\nbt\LittleEndianNbtSerializer;
use pocketmine\nbt\NBT;
use pocketmine\nbt\NbtDataException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\network\mcpe\protocol\layout\CommonLayouts;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\serializer\BitSet;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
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
use pocketmine\utils\BinaryDataException;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;
use function array_key_exists;
use function strrev;
use const PHP_INT_MAX;

final class PacketReader implements PacketDescriber{
	use PacketDescriberTrait;

	private const METADATA_END = 0x7f;
	private const METADATA_ITEM = 5;

	public function __construct(
		private readonly CommonLayouts $layouts,
		private readonly ByteBufferReader $in,
		private readonly DecodeBudget $budget = new DecodeBudget()
	){}

	public function getLayouts() : CommonLayouts{ return $this->layouts; }

	public function getBuffer() : ByteBufferReader{ return $this->in; }

	/**
	 * @throws PacketDecodeException
	 */
	public function string(?string $value, ?\Closure $length = null, int $max = PHP_INT_MAX) : string{
		$size = $length === null ? VarInt::readUnsignedInt($this->in) : $length($this, null);
		if($size < 0 || $size > $max || $size > $this->in->getUnreadLength()){
			throw new PacketDecodeException("String length $size is out of range");
		}
		$this->budget->charge(1 + ($size >> 6));
		return $this->in->readByteArray($size);
	}

	/**
	 * @throws PacketDecodeException
	 */
	public function list(?array $items, \Closure $describeItem, ?\Closure $count = null, int $max = PHP_INT_MAX, int $minItemSize = 1) : array{
		$size = $count === null ? VarInt::readUnsignedInt($this->in) : $count($this, null);
		if($size < 0 || $size > $max || $size * $minItemSize > $this->in->getUnreadLength()){
			throw new PacketDecodeException("List count $size is out of range");
		}
		$this->budget->charge($size);
		$result = [];
		for($i = 0; $i < $size; ++$i){
			$result[] = $describeItem($this, null);
		}
		return $result;
	}

	public function map(?array $items, \Closure $describeKey, \Closure $describeValue, ?\Closure $count = null, int $max = PHP_INT_MAX, int $minItemSize = 2) : array{
		$size = $count === null ? VarInt::readUnsignedInt($this->in) : $count($this, null);
		if($size < 0 || $size > $max || $size * $minItemSize > $this->in->getUnreadLength()){
			throw new PacketDecodeException("Map count $size is out of range");
		}
		$this->budget->charge($size);
		$result = [];
		for($i = 0; $i < $size; ++$i){
			$key = $describeKey($this, null);
			if(array_key_exists($key, $result)){
				throw new PacketDecodeException("Duplicate key $key");
			}
			$result[$key] = $describeValue($this, null);
		}
		return $result;
	}

	public function object(?object $value, TypeLayout $layout) : object{
		return $layout->describe($this, $layout->blank());
	}

	public function unsignedByte(?int $value) : int{ return Byte::readUnsigned($this->in); }

	public function signedByte(?int $value) : int{ return Byte::readSigned($this->in); }

	public function unsignedShortLE(?int $value) : int{ return LE::readUnsignedShort($this->in); }

	public function signedShortLE(?int $value) : int{ return LE::readSignedShort($this->in); }

	public function unsignedIntLE(?int $value) : int{ return LE::readUnsignedInt($this->in); }

	public function signedIntLE(?int $value) : int{ return LE::readSignedInt($this->in); }

	public function unsignedVarInt(?int $value) : int{ return VarInt::readUnsignedInt($this->in); }

	public function unsignedLongLE(?int $value) : int{ return LE::readUnsignedLong($this->in); }

	public function signedLongLE(?int $value) : int{ return LE::readSignedLong($this->in); }

	public function unsignedShortBE(?int $value) : int{ return BE::readUnsignedShort($this->in); }

	public function signedShortBE(?int $value) : int{ return BE::readSignedShort($this->in); }

	public function signedIntBE(?int $value) : int{ return BE::readSignedInt($this->in); }

	public function signedLongBE(?int $value) : int{ return BE::readSignedLong($this->in); }

	public function floatBE(?float $value) : float{ return BE::readFloat($this->in); }

	public function unsignedIntBE(?int $value) : int{ return BE::readUnsignedInt($this->in); }

	public function signedVarInt(?int $value) : int{ return VarInt::readSignedInt($this->in); }

	public function unsignedVarLong(?int $value) : int{ return VarInt::readUnsignedLong($this->in); }

	public function signedVarLong(?int $value) : int{ return VarInt::readSignedLong($this->in); }

	public function floatLE(?float $value) : float{ return LE::readFloat($this->in); }

	public function doubleLE(?float $value) : float{ return LE::readDouble($this->in); }

	public function bool(?bool $value) : bool{
		return Byte::readUnsigned($this->in) !== 0;
	}

	public function byteArray(?string $value, int $length) : string{ return $this->in->readByteArray($length); }

	public function dummyOptional() : void{
		$dummy = Byte::readUnsigned($this->in);
		if($dummy !== 1){
			throw new PacketDecodeException("Dummy optional first byte should always be 1, got $dummy");
		}
	}

	public function compoundNbt(?CacheableNbt $value) : CacheableNbt{
		$start = $this->in->getOffset();
		$root = CommonTypes::getNbtCompoundRoot($this->in);
		$this->budget->charge(1 + (($this->in->getOffset() - $start) >> 6));
		return new CacheableNbt($root);
	}

	public function headlessNbt(?Tag $value) : Tag{
		$offset = $this->in->getOffset();
		try{
			$tag = (new NetworkNbtSerializer())->readHeadless($this->in->getData(), NBT::TAG_Compound, $offset);
		}catch(NbtDataException|BinaryDataException $e){
			throw PacketDecodeException::wrap($e);
		}
		$this->budget->charge(1 + (($offset - $this->in->getOffset()) >> 6));
		$this->in->setOffset($offset);
		return $tag;
	}

	public function bitSet(?BitSet $value, int $length) : BitSet{ return BitSet::read($this->in, $length); }

	public function color(?Color $value) : Color{ return Color::fromARGB(LE::readUnsignedInt($this->in)); }

	public function colorRgbaBE(?Color $value) : Color{ return Color::fromRGBA(BE::readUnsignedInt($this->in)); }

	public function colorRgbaFlippedVarInt(?Color $value) : Color{ return Color::fromRGBA(Binary::flipIntEndianness(VarInt::readUnsignedInt($this->in))); }

	public function vector3(?Vector3 $value) : Vector3{
		return new Vector3(LE::readFloat($this->in), LE::readFloat($this->in), LE::readFloat($this->in));
	}

	public function blockPositionBE(?BlockPosition $value) : BlockPosition{
		return new BlockPosition(BE::readSignedInt($this->in), BE::readSignedInt($this->in), BE::readSignedInt($this->in));
	}

	public function vector3BE(?Vector3 $value) : Vector3{
		return new Vector3(BE::readFloat($this->in), BE::readFloat($this->in), BE::readFloat($this->in));
	}

	public function vector2(?Vector2 $value) : Vector2{
		return new Vector2(LE::readFloat($this->in), LE::readFloat($this->in));
	}

	public function blockPosition(?BlockPosition $value, bool $signedY = true) : BlockPosition{
		$x = VarInt::readSignedInt($this->in);
		$y = $signedY ? VarInt::readSignedInt($this->in) : Binary::signInt(VarInt::readUnsignedInt($this->in));
		return new BlockPosition($x, $y, VarInt::readSignedInt($this->in));
	}

	public function actorUniqueId(?int $value) : int{ return VarInt::readSignedLong($this->in); }

	public function actorRuntimeId(?int $value) : int{ return VarInt::readUnsignedLong($this->in); }

	public function uuid(?UuidInterface $value) : UuidInterface{
		$first = strrev($this->in->readByteArray(8));
		return Uuid::fromBytes($first . strrev($this->in->readByteArray(8)));
	}

	public function shortIdItemStack(?ItemStack $value) : ItemStack{
		$id = BE::readSignedShort($this->in);
		if($id <= 0){
			return ItemStack::null();
		}
		$count = Byte::readUnsigned($this->in);
		$meta = BE::readUnsignedShort($this->in);
		$extraLength = LE::readUnsignedShort($this->in);
		$this->budget->charge(1 + ($extraLength >> 6));
		return new ItemStack($id, $meta, $count, 0, $this->in->readByteArray($extraLength));
	}

	public function packedEntityMetadata(?array $value) : array{
		$data = [];
		while(($header = Byte::readUnsigned($this->in)) !== self::METADATA_END){
			$this->budget->charge(1);
			$key = $header & 0x1f;
			if(isset($data[$key])){
				throw new PacketDecodeException("Duplicate packed entity metadata key $key");
			}
			$data[$key] = match($header >> 5){
				ByteMetadataProperty::ID => new ByteMetadataProperty(Byte::readUnsigned($this->in)),
				ShortMetadataProperty::ID => new ShortMetadataProperty(LE::readSignedShort($this->in)),
				IntMetadataProperty::ID => new IntMetadataProperty(LE::readSignedInt($this->in)),
				FloatMetadataProperty::ID => new FloatMetadataProperty(LE::readFloat($this->in)),
				StringMetadataProperty::ID => new StringMetadataProperty($this->string(null, self::describeShortLE(...))),
				BlockPosMetadataProperty::ID => new BlockPosMetadataProperty(new BlockPosition(LE::readSignedInt($this->in), LE::readSignedInt($this->in), LE::readSignedInt($this->in))),
				LongMetadataProperty::ID => new LongMetadataProperty(LE::readSignedLong($this->in)),
				self::METADATA_ITEM => new ItemStackMetadataProperty($this->metadataItem()),
				default => throw new PacketDecodeException("Unsupported packed entity metadata type " . ($header >> 5)),
			};
		}
		return $data;
	}

	private function metadataItem() : ItemStack{
		$id = LE::readSignedShort($this->in);
		$count = Byte::readUnsigned($this->in);
		$meta = LE::readUnsignedShort($this->in);
		if($id <= 0){
			return new ItemStack(0, $meta, $count, 0, "");
		}
		$extraLength = LE::readUnsignedShort($this->in);
		$this->budget->charge(1 + ($extraLength >> 6));
		return new ItemStack($id, $meta, $count, 0, $this->in->readByteArray($extraLength));
	}

	private static function describeShortLE(PacketDescriber $d, ?int $length) : int{
		return $d->unsignedShortLE($length);
	}

	public function framedObject(?object $value, TypeLayout $layout, \Closure $length) : object{
		$size = $length($this, null);
		if($size < 0 || $size > $this->in->getUnreadLength()){
			throw new PacketDecodeException("Frame length $size is out of range");
		}
		$this->budget->charge(1 + ($size >> 6));
		$frame = new ByteBufferReader($this->in->readByteArray($size));
		$result = $layout->describe(new self($this->layouts, $frame, $this->budget), $layout->blank());
		if($frame->getUnreadLength() > 0){
			throw new PacketDecodeException($frame->getUnreadLength() . " bytes of the frame are left over");
		}
		return $result;
	}

	/**
	 * @phpstan-param CacheableNbt<CompoundTag>|null $value
	 * @phpstan-return CacheableNbt<CompoundTag>
	 */
	public function littleEndianCompoundNbt(?CacheableNbt $value) : CacheableNbt{
		$offset = $this->in->getOffset();
		try{
			$root = (new LittleEndianNbtSerializer())->read($this->in->getData(), $offset)->mustGetCompoundTag();
		}catch(NbtDataException | BinaryDataException $e){
			throw PacketDecodeException::wrap($e);
		}
		$this->budget->charge(1 + (($offset - $this->in->getOffset()) >> 6));
		$this->in->setOffset($offset);
		return new CacheableNbt($root);
	}

	public function uuidBE(?UuidInterface $value) : UuidInterface{ return Uuid::fromBytes($this->in->readByteArray(16)); }

	public function rotationByte(?float $value) : float{ return Byte::readUnsigned($this->in) * (360 / 256); }
}
