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

use pocketmine\math\Vector3;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\network\mcpe\protocol\CameraInstructionPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstructionColor;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstructionTime;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEase;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionRotation;
use function count;
use function is_infinite;
use function is_nan;

/**
 * @phpstan-extends PacketLayout<CameraInstructionPacket>
 */
#[DescribesPacket(CameraInstructionPacket::class, id: CameraInstructionPacket::NETWORK_ID)]
class CameraInstructionLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		[$p->set, $p->clear, $p->fade] = $d->mapped(
			[$p->set, $p->clear, $p->fade],
			static fn(PacketDescriber $d, ?CacheableNbt $nbt) : CacheableNbt => $d->compoundNbt($nbt),
			self::fromNbt(...),
			self::toNbt(...)
		);
	}

	/**
	 * @phpstan-param CacheableNbt<CompoundTag> $nbt
	 * @phpstan-return array{CameraSetInstruction|null, bool|null, CameraFadeInstruction|null}
	 */
	private static function fromNbt(CacheableNbt $nbt) : array{
		$root = $nbt->getRoot();

		$setTag = $root->getCompoundTag("set");
		$fadeTag = $root->getCompoundTag("fade");

		return [
			$setTag === null ? null : self::setFromNbt($setTag),
			$root->getTag("clear") === null ? null : $root->getByte("clear") !== 0,
			$fadeTag === null ? null : self::fadeFromNbt($fadeTag),
		];
	}

	/**
	 * @phpstan-param array{CameraSetInstruction|null, bool|null, CameraFadeInstruction|null} $fields
	 * @phpstan-return CacheableNbt<CompoundTag>
	 */
	private static function toNbt(array $fields) : CacheableNbt{
		[$set, $clear, $fade] = $fields;
		$root = CompoundTag::create();

		if($set !== null){
			$root->setTag("set", self::setToNbt($set));
		}
		if($clear !== null){
			$root->setByte("clear", (int) $clear);
		}
		if($fade !== null){
			$root->setTag("fade", self::fadeToNbt($fade));
		}

		return new CacheableNbt($root);
	}

	private static function setFromNbt(CompoundTag $nbt) : CameraSetInstruction{
		$easeTag = $nbt->getCompoundTag("ease");
		$ease = $easeTag === null ? null : new CameraSetInstructionEase(CameraSetInstructionEaseType::fromPacket($easeTag->getString("type")), $easeTag->getFloat("time"));

		$positionTag = $nbt->getCompoundTag("pos");
		$rotationTag = $nbt->getCompoundTag("rot");
		$facingTag = $nbt->getCompoundTag("facing");

		return new CameraSetInstruction(
			$nbt->getInt("preset"),
			$ease,
			$positionTag === null ? null : self::vector3FromNbt($positionTag, "pos"),
			$rotationTag === null ? null : new CameraSetInstructionRotation($rotationTag->getFloat("x"), $rotationTag->getFloat("y")),
			$facingTag === null ? null : self::vector3FromNbt($facingTag, "facing"),
			null,
			null,
			$nbt->getByte("default", 0) !== 0,
			false
		);
	}

	private static function setToNbt(CameraSetInstruction $set) : CompoundTag{
		$nbt = CompoundTag::create();
		$nbt->setInt("preset", $set->getPreset());

		$ease = $set->getEase();
		if($ease !== null){
			$nbt->setTag("ease", CompoundTag::create()
				->setString("type", $ease->getType()->value)
				->setFloat("time", $ease->getDuration())
			);
		}
		$position = $set->getCameraPosition();
		if($position !== null){
			$nbt->setTag("pos", self::vector3ToNbt($position, "pos"));
		}
		$rotation = $set->getRotation();
		if($rotation !== null){
			$nbt->setTag("rot", CompoundTag::create()
				->setFloat("x", $rotation->getPitch())
				->setFloat("y", $rotation->getYaw())
			);
		}
		$facing = $set->getFacingPosition();
		if($facing !== null){
			$nbt->setTag("facing", self::vector3ToNbt($facing, "facing"));
		}
		$default = $set->getDefault();
		if($default !== null){
			$nbt->setByte("default", $default ? 1 : 0);
		}

		return $nbt;
	}

	private static function fadeFromNbt(CompoundTag $nbt) : CameraFadeInstruction{
		$time = $nbt->getCompoundTag("time") ?? throw new InvalidPacketDataException("Missing time tag");
		$color = $nbt->getCompoundTag("color") ?? throw new InvalidPacketDataException("Missing color tag");

		return new CameraFadeInstruction(
			new CameraFadeInstructionTime($time->getFloat("fadeIn"), $time->getFloat("hold"), $time->getFloat("fadeOut")),
			new CameraFadeInstructionColor($color->getFloat("r"), $color->getFloat("g"), $color->getFloat("b"))
		);
	}

	private static function fadeToNbt(CameraFadeInstruction $fade) : CompoundTag{
		$nbt = CompoundTag::create();

		$time = $fade->getTime();
		if($time !== null){
			$nbt->setTag("time", CompoundTag::create()
				->setFloat("fadeIn", $time->getFadeInTime())
				->setFloat("hold", $time->getStayTime())
				->setFloat("fadeOut", $time->getFadeOutTime())
			);
		}
		$color = $fade->getColor();
		if($color !== null){
			$nbt->setTag("color", CompoundTag::create()
				->setFloat("r", $color->getRed())
				->setFloat("g", $color->getGreen())
				->setFloat("b", $color->getBlue())
			);
		}

		return $nbt;
	}

	private static function vector3ToNbt(Vector3 $vector, string $tagName) : CompoundTag{
		return CompoundTag::create()->setTag($tagName, new ListTag([
			new FloatTag($vector->x),
			new FloatTag($vector->y),
			new FloatTag($vector->z),
		]));
	}

	private static function vector3FromNbt(CompoundTag $nbt, string $tagName) : ?Vector3{
		$list = $nbt->getTag($tagName);
		if($list === null){
			return null;
		}
		if(!($list instanceof ListTag) || $list->getTagType() !== NBT::TAG_Float){
			throw new InvalidPacketDataException("'$tagName' should be a List<Double> or List<Float>");
		}
		/** @var FloatTag[] $values */
		$values = $list->getValue();
		if(count($values) !== 3){
			throw new InvalidPacketDataException("Expected exactly 3 entries in '$tagName' tag");
		}
		$components = ["x" => $values[0]->getValue(), "y" => $values[1]->getValue(), "z" => $values[2]->getValue()];
		foreach($components as $component => $value){
			if(is_infinite($value)){
				throw new InvalidPacketDataException("$component component of '$tagName' contains invalid infinite value");
			}
			if(is_nan($value)){
				throw new InvalidPacketDataException("$component component of '$tagName' contains invalid NaN value");
			}
		}

		return new Vector3($components["x"], $components["y"], $components["z"]);
	}
}
