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

namespace pocketmine\network\mcpe\protocol\version\v1_26_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategoryPriorities;
use pocketmine\network\mcpe\protocol\types\camera\CameraAimAssistCategoryPriority;
use pocketmine\network\mcpe\protocol\version\v1_21_50\layout\common\CameraAimAssistCategoryPrioritiesLayout as Root;

#[OverridesLayout(Root::class)]
class CameraAimAssistCategoryPrioritiesLayout extends Root{
	public function describe(PacketDescriber $d, object $source) : CameraAimAssistCategoryPriorities{
		$entities = $d->list($source->getEntities(), static fn(PacketDescriber $d, ?CameraAimAssistCategoryPriority $v) : CameraAimAssistCategoryPriority => $d->object($v, $d->getLayouts()->cameraAimAssistCategoryPriority));
		$blocks = $d->list($source->getBlocks(), static fn(PacketDescriber $d, ?CameraAimAssistCategoryPriority $v) : CameraAimAssistCategoryPriority => $d->object($v, $d->getLayouts()->cameraAimAssistCategoryPriority));
		$blockTags = $d->list($source->getBlockTags(), static fn(PacketDescriber $d, ?CameraAimAssistCategoryPriority $v) : CameraAimAssistCategoryPriority => $d->object($v, $d->getLayouts()->cameraAimAssistCategoryPriority));
		$entityTypeFamilies = $d->list($source->getEntityTypeFamilies(), static fn(PacketDescriber $d, ?CameraAimAssistCategoryPriority $v) : CameraAimAssistCategoryPriority => $d->object($v, $d->getLayouts()->cameraAimAssistCategoryPriority));
		$defaultEntityPriority = $d->optional($source->getDefaultEntityPriority(), static fn(PacketDescriber $d, ?int $v) : int => $d->signedIntLE($v));
		$defaultBlockPriority = $d->optional($source->getDefaultBlockPriority(), static fn(PacketDescriber $d, ?int $v) : int => $d->signedIntLE($v));

		return new CameraAimAssistCategoryPriorities($entities, $blocks, $blockTags, $entityTypeFamilies, $defaultEntityPriority, $defaultBlockPriority);
	}
}
