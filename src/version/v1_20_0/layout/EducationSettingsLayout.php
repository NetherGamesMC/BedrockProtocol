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

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\EducationSettingsPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\types\EducationSettingsAgentCapabilities;
use pocketmine\network\mcpe\protocol\types\EducationSettingsExternalLinkSettings;

/**
 * @phpstan-extends PacketLayout<EducationSettingsPacket>
 */
#[DescribesPacket(EducationSettingsPacket::class, id: EducationSettingsPacket::NETWORK_ID)]
class EducationSettingsLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->codeBuilderDefaultUri = $d->string($p->codeBuilderDefaultUri ?? null);
		$p->codeBuilderTitle = $d->string($p->codeBuilderTitle ?? null);
		$p->canResizeCodeBuilder = $d->bool($p->canResizeCodeBuilder ?? null);
		$p->disableLegacyTitleBar = $d->bool($p->disableLegacyTitleBar ?? null);
		$p->postProcessFilter = $d->string($p->postProcessFilter ?? null);
		$p->screenshotBorderResourcePath = $d->string($p->screenshotBorderResourcePath ?? null);
		$p->agentCapabilities = $d->optional(
			$p->agentCapabilities ?? null,
			static fn(PacketDescriber $d, ?EducationSettingsAgentCapabilities $item) : EducationSettingsAgentCapabilities => $d->object($item, $d->getLayouts()->educationSettingsAgentCapabilities)
		);
		$p->codeBuilderOverrideUri = $d->optional(
			$p->codeBuilderOverrideUri ?? null,
			static fn(PacketDescriber $d, ?string $item) : string => $d->string($item)
		);
		$p->hasQuiz = $d->bool($p->hasQuiz ?? null);
		$p->linkSettings = $d->optional(
			$p->linkSettings ?? null,
			static fn(PacketDescriber $d, ?EducationSettingsExternalLinkSettings $item) : EducationSettingsExternalLinkSettings => $d->object($item, $d->getLayouts()->educationSettingsExternalLinkSettings)
		);
	}
}
