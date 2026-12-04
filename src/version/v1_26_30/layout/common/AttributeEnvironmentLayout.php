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

namespace pocketmine\network\mcpe\protocol\version\v1_26_30\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\types\AttributeValue;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\types\NoiseAlignment;
use pocketmine\network\mcpe\protocol\types\NoiseAlignmentType;
use pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common\AttributeEnvironmentLayout as Root;

/**
 * @phpstan-import-type FLAT from Root
 */
#[OverridesLayout(Root::class)]
class AttributeEnvironmentLayout extends Root{
	/**
	 * @phpstan-param FLAT|null $flat
	 * @phpstan-return FLAT
	 */
	protected function describeFlat(PacketDescriber $d, ?array $flat) : array{
		$flat ??= self::blankFlat();
		$from = $d->optional($flat['from'], static fn(PacketDescriber $d, ?AttributeValue $v) : AttributeValue => $d->variant($v, $d->getLayouts()->attributeValue));
		$attribute = $d->variant($flat['attribute'], $d->getLayouts()->attributeValue);
		$to = $d->optional($flat['to'], static fn(PacketDescriber $d, ?AttributeValue $v) : AttributeValue => $d->variant($v, $d->getLayouts()->attributeValue));
		$currentTransitionTicks = $d->unsignedIntLE($flat['currentTransitionTicks']);
		$totalTransitionTicks = $d->unsignedIntLE($flat['totalTransitionTicks']);
		$easeType = CameraSetInstructionEaseType::fromPacket($d->string($flat['easeType']->value));
		$localTransitionTicks = $d->unsignedIntLE($flat['localTransitionTicks']);
		$noiseTransition = $d->bool($flat['noiseTransition']);
		$noiseAlignment = new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, 0);

		return ['from' => $from, 'attribute' => $attribute, 'to' => $to, 'currentTransitionTicks' => $currentTransitionTicks, 'totalTransitionTicks' => $totalTransitionTicks, 'easeType' => $easeType, 'localTransitionTicks' => $localTransitionTicks, 'noiseTransition' => $noiseTransition, 'noiseAlignment' => $noiseAlignment];
	}
}
