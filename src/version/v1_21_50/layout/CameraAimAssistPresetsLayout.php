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

namespace pocketmine\network\mcpe\protocol\version\v1_21_50\layout;

use pocketmine\network\mcpe\protocol\CameraAimAssistPresetsPacket;
use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategory;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistPreset;

/**
 * @phpstan-extends PacketLayout<CameraAimAssistPresetsPacket>
 */
#[DescribesPacket(CameraAimAssistPresetsPacket::class, id: CameraAimAssistPresetsPacket::NETWORK_ID)]
class CameraAimAssistPresetsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$this->describeCategories($d, $p);
		$this->describePresets($d, $p);
	}

	protected function describeCategories(PacketDescriber $d, CameraAimAssistPresetsPacket $p) : void{
		$p->categories = $d->mapped(
			$p->categories ?? null,
			static fn(PacketDescriber $d, ?array $groups) : array => $d->list($groups, self::describeGroup(...)),
			self::flatten(...),
			self::group(...)
		);
	}

	protected function describePresets(PacketDescriber $d, CameraAimAssistPresetsPacket $p) : void{
		$p->presets = $d->list($p->presets ?? null, static fn(PacketDescriber $d, ?CameraAimAssistPreset $preset) : CameraAimAssistPreset => $d->object($preset, $d->getLayouts()->cameraAimAssistPreset));
	}

	/**
	 * @phpstan-param array{string, list<CameraAimAssistCategory>}|null $group
	 * @phpstan-return array{string, list<CameraAimAssistCategory>}
	 */
	private static function describeGroup(PacketDescriber $d, ?array $group) : array{
		return [
			$d->string($group[0] ?? null),
			$d->list($group[1] ?? null, static fn(PacketDescriber $d, ?CameraAimAssistCategory $category) : CameraAimAssistCategory => $d->object($category, $d->getLayouts()->cameraAimAssistCategory)),
		];
	}

	/**
	 * @phpstan-param list<array{string, list<CameraAimAssistCategory>}> $groups
	 * @phpstan-return list<CameraAimAssistCategory>
	 */
	private static function flatten(array $groups) : array{
		$categories = [];
		foreach($groups as [, $inner]){
			foreach($inner as $category){
				$categories[] = $category;
			}
		}
		return $categories;
	}

	/**
	 * @phpstan-param list<CameraAimAssistCategory> $categories
	 * @phpstan-return list<array{string, list<CameraAimAssistCategory>}>
	 */
	private static function group(array $categories) : array{
		$groups = [];
		foreach($categories as $category){
			$groups[] = [$category->getName(), [$category]];
		}
		return $groups;
	}
}
