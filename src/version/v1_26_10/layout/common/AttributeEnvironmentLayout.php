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

namespace pocketmine\network\mcpe\protocol\version\v1_26_10\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\InvalidPacketDataException;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironment;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentConstant;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentNoiseTransition;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentNoiseTransitionSettings;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentPayload;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentTransition;
use pocketmine\network\mcpe\protocol\types\AttributeEnvironmentTransitionSettings;
use pocketmine\network\mcpe\protocol\types\AttributeValue;
use pocketmine\network\mcpe\protocol\types\AttributeValueBool;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstructionEaseType;
use pocketmine\network\mcpe\protocol\types\NoiseAlignment;
use pocketmine\network\mcpe\protocol\types\NoiseAlignmentType;

/**
 * @phpstan-type FLAT array{from: AttributeValue|null, attribute: AttributeValue, to: AttributeValue|null, currentTransitionTicks: int, totalTransitionTicks: int, easeType: CameraSetInstructionEaseType, localTransitionTicks: int, noiseTransition: bool, noiseAlignment: NoiseAlignment}
 * @phpstan-extends TypeLayout<AttributeEnvironment>
 */
class AttributeEnvironmentLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : AttributeEnvironment{
		$name = $d->string($source->getName());
		$payload = $d->mapped($source->getPayload(), $this->describeFlat(...), self::payloadFromFlat(...), self::payloadToFlat(...));

		return new AttributeEnvironment($name, $payload);
	}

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
		$localTransitionTicks = 0;
		$noiseTransition = false;
		$noiseAlignment = new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, 0);

		return ['from' => $from, 'attribute' => $attribute, 'to' => $to, 'currentTransitionTicks' => $currentTransitionTicks, 'totalTransitionTicks' => $totalTransitionTicks, 'easeType' => $easeType, 'localTransitionTicks' => $localTransitionTicks, 'noiseTransition' => $noiseTransition, 'noiseAlignment' => $noiseAlignment];
	}

	/**
	 * @phpstan-return FLAT
	 */
	protected static function blankFlat() : array{
		$value = new AttributeValueBool(false, '');
		return ['from' => null, 'attribute' => $value, 'to' => null, 'currentTransitionTicks' => 0, 'totalTransitionTicks' => 0, 'easeType' => CameraSetInstructionEaseType::LINEAR, 'localTransitionTicks' => 0, 'noiseTransition' => false, 'noiseAlignment' => new NoiseAlignment(NoiseAlignmentType::MIN_LOCAL_TRANSITION_END, 0)];
	}

	/**
	 * @phpstan-param FLAT $flat
	 */
	private static function payloadFromFlat(array $flat) : AttributeEnvironmentPayload{
		['from' => $from, 'attribute' => $attribute, 'to' => $to] = $flat;
		if($flat['noiseTransition']){
			return new AttributeEnvironmentNoiseTransition(
				$from ?? $attribute,
				$to ?? $attribute,
				new AttributeEnvironmentNoiseTransitionSettings($flat['totalTransitionTicks'], $flat['currentTransitionTicks'], $flat['easeType'], '', $flat['localTransitionTicks'], '', $flat['noiseAlignment'])
			);
		}
		if($from !== null || $to !== null){
			return new AttributeEnvironmentTransition(
				$from ?? $attribute,
				$to ?? $attribute,
				new AttributeEnvironmentTransitionSettings($flat['totalTransitionTicks'], $flat['currentTransitionTicks'], $flat['easeType'], '')
			);
		}
		return new AttributeEnvironmentConstant($attribute);
	}

	/**
	 * @phpstan-return FLAT
	 */
	private static function payloadToFlat(AttributeEnvironmentPayload $payload) : array{
		$flat = self::blankFlat();
		if($payload instanceof AttributeEnvironmentConstant){
			$flat['attribute'] = $payload->getAttribute();
		}elseif($payload instanceof AttributeEnvironmentTransition){
			$flat['attribute'] = $flat['from'] = $payload->getFromAttribute();
			$flat['to'] = $payload->getToAttribute();
			$settings = $payload->getSettings();
			$flat['totalTransitionTicks'] = $settings->getTotalTransitionTicks();
			$flat['currentTransitionTicks'] = $settings->getCurrentTransitionTicks();
			$flat['easeType'] = $settings->getEaseType();
		}elseif($payload instanceof AttributeEnvironmentNoiseTransition){
			$flat['attribute'] = $flat['from'] = $payload->getFromAttribute();
			$flat['to'] = $payload->getToAttribute();
			$settings = $payload->getSettings();
			$flat['totalTransitionTicks'] = $settings->getTotalTransitionTicks();
			$flat['currentTransitionTicks'] = $settings->getCurrentTransitionTicks();
			$flat['easeType'] = $settings->getEaseType();
			$flat['localTransitionTicks'] = $settings->getLocalTransitionTicks();
			$flat['noiseTransition'] = true;
			$flat['noiseAlignment'] = $settings->getNoiseAlignment();
		}else{
			throw new InvalidPacketDataException("Unsupported attribute environment payload " . $payload::class);
		}
		return $flat;
	}

	protected function createBlank() : AttributeEnvironment{
		return new AttributeEnvironment('', new AttributeEnvironmentConstant(new AttributeValueBool(false, '')));
	}
}
