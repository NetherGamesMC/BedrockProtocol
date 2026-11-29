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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\skin\PersonaPieceTintColor;
use pocketmine\network\mcpe\protocol\types\skin\PersonaSkinPiece;
use pocketmine\network\mcpe\protocol\types\skin\SkinAnimation;
use pocketmine\network\mcpe\protocol\types\skin\SkinArmSizeType;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;

/**
 * @phpstan-extends TypeLayout<SkinData>
 */
class SkinDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : SkinData{
		$skinId = $d->string($source->getSkinId());
		$playFabId = $d->string($source->getPlayFabId());
		$resourcePatch = $d->string($source->getResourcePatch());
		$skinImage = $d->object($source->getSkinImage(), $d->getLayouts()->skinImage);
		$animations = $d->list(
			$source->getAnimations(),
			static fn(PacketDescriber $d, ?SkinAnimation $item) : SkinAnimation => $d->object($item, $d->getLayouts()->skinAnimation),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			PHP_INT_MAX,
			21
		);
		$capeImage = $d->object($source->getCapeImage(), $d->getLayouts()->skinImage);
		$geometryData = $d->string($source->getGeometryDataJson() === SkinData::GEOMETRY_DATA_NONE ? '' : $source->getGeometryDataJson());
		$geometryDataVersion = $d->string($source->getGeometryDataEngineVersion());
		$animationData = $d->string($source->getAnimationData());
		$capeId = $d->string($source->getCapeId());
		$fullSkinId = $d->string($source->getFullSkinId());
		$armSize = $d->mapped(
			$source->getArmSize(),
			static fn(PacketDescriber $d, ?string $size) : string => $d->string($size),
			static fn(string $size) : SkinArmSizeType => SkinArmSizeType::tryFrom($size) ?? SkinArmSizeType::WIDE,
			static fn(SkinArmSizeType $size) : string => $size->value
		);
		$skinColor = $d->object($source->getSkinColor(), $d->getLayouts()->legacySkinColorString);
		$personaPieces = $d->list(
			$source->getPersonaPieces(),
			static fn(PacketDescriber $d, ?PersonaSkinPiece $item) : PersonaSkinPiece => $d->object($item, $d->getLayouts()->personaSkinPiece),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			PHP_INT_MAX,
			5
		);
		$pieceTintColors = $d->list(
			$source->getPieceTintColors(),
			static fn(PacketDescriber $d, ?PersonaPieceTintColor $item) : PersonaPieceTintColor => $d->object($item, $d->getLayouts()->personaPieceTintColor),
			static fn(PacketDescriber $d, ?int $count) : int => $d->unsignedIntLE($count),
			PHP_INT_MAX,
			5
		);
		$premium = $d->bool($source->isPremium());
		$persona = $d->bool($source->isPersona());
		$capeOnClassic = $d->bool($source->isPersonaCapeOnClassic());
		$isPrimaryUser = $d->bool($source->isPrimaryUser());
		$override = $d->bool($source->isOverride());

		return new SkinData(
			$skinId,
			$playFabId,
			$resourcePatch,
			$skinImage,
			$animations,
			$capeImage,
			$geometryData,
			$geometryDataVersion,
			$animationData,
			$capeId,
			$fullSkinId,
			$armSize,
			$skinColor,
			$personaPieces,
			$pieceTintColors,
			SkinData::TRUSTED_SKIN_TRUE,
			$premium,
			$persona,
			$capeOnClassic,
			$isPrimaryUser,
			$override
		);
	}

	protected function createBlank() : SkinData{
		return new SkinData('', '', '', new SkinImage(0, 0, ''));
	}
}
