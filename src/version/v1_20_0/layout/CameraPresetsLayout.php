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

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\network\mcpe\protocol\CameraPresetsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\camera\CameraPreset;
use function array_map;

/**
 * @phpstan-extends PacketLayout<CameraPresetsPacket>
 */
#[DescribesPacket(CameraPresetsPacket::class, id: CameraPresetsPacket::NETWORK_ID)]
class CameraPresetsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->presets = $d->mapped(
			$p->presets ?? null,
			static fn(PacketDescriber $d, ?CacheableNbt $nbt) : CacheableNbt => $d->compoundNbt($nbt),
			self::fromNbt(...),
			static::toNbt(...)
		);
	}

	/**
	 * @phpstan-param CacheableNbt<CompoundTag> $nbt
	 * @phpstan-return list<CameraPreset>
	 */
	private static function fromNbt(CacheableNbt $nbt) : array{
		$presets = [];
		foreach($nbt->getRoot()->getListTag("presets") ?? throw new InvalidPacketDataException("Missing presets tag") as $tag){
			if(!$tag instanceof CompoundTag){
				throw new InvalidPacketDataException("Expected CompoundTag, got " . $tag->getType());
			}
			$presets[] = self::presetFromNbt($tag);
		}

		return $presets;
	}

	/**
	 * @param CameraPreset[] $presets
	 * @phpstan-param list<CameraPreset> $presets
	 * @phpstan-return CacheableNbt<CompoundTag>
	 */
	protected static function toNbt(array $presets) : CacheableNbt{
		return new CacheableNbt(CompoundTag::create()->setTag("presets", new ListTag(array_map(static::presetToNbt(...), $presets))));
	}

	private static function presetFromNbt(CompoundTag $nbt) : CameraPreset{
		$audioListenerType = $nbt->getTag("audio_listener_type") === null ? null : match($nbt->getString("audio_listener_type")){
			"camera" => CameraPreset::AUDIO_LISTENER_TYPE_CAMERA,
			"player" => CameraPreset::AUDIO_LISTENER_TYPE_PLAYER,
			default => throw new InvalidPacketDataException("Invalid audio listener type: " . $nbt->getString("audio_listener_type")),
		};

		return new CameraPreset(
			$nbt->getString("identifier"),
			$nbt->getString("inherit_from"),
			$nbt->getTag("pos_x") === null ? null : $nbt->getFloat("pos_x"),
			$nbt->getTag("pos_y") === null ? null : $nbt->getFloat("pos_y"),
			$nbt->getTag("pos_z") === null ? null : $nbt->getFloat("pos_z"),
			$nbt->getTag("rot_x") === null ? null : $nbt->getFloat("rot_x"),
			$nbt->getTag("rot_y") === null ? null : $nbt->getFloat("rot_y"),
			null, null, null, null, null, null, null, null, null, null, null,
			$audioListenerType,
			$nbt->getTag("player_effects") === null ? null : $nbt->getByte("player_effects") !== 0,
			null, null, null, false, null
		);
	}

	protected static function presetToNbt(CameraPreset $preset) : CompoundTag{
		$nbt = CompoundTag::create()
			->setString("identifier", $preset->getName())
			->setString("inherit_from", $preset->getParent());

		$x = $preset->getXPosition();
		if($x !== null){
			$nbt->setFloat("pos_x", $x);
		}
		$y = $preset->getYPosition();
		if($y !== null){
			$nbt->setFloat("pos_y", $y);
		}
		$z = $preset->getZPosition();
		if($z !== null){
			$nbt->setFloat("pos_z", $z);
		}
		$pitch = $preset->getPitch();
		if($pitch !== null){
			$nbt->setFloat("rot_x", $pitch);
		}
		$yaw = $preset->getYaw();
		if($yaw !== null){
			$nbt->setFloat("rot_y", $yaw);
		}

		return $nbt;
	}
}
