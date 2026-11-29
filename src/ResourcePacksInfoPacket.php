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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\resourcepacks\BehaviorPackInfoEntry;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;
use Ramsey\Uuid\UuidInterface;

#[DescribedFields]
class ResourcePacksInfoPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::RESOURCE_PACKS_INFO_PACKET;

	/**
	 * @var ResourcePackInfoEntry[]
	 * @phpstan-var list<ResourcePackInfoEntry>
	 */
	public array $resourcePackEntries = [];
	/**
	 * @var BehaviorPackInfoEntry[]
	 * @phpstan-var list<BehaviorPackInfoEntry>
	 */
	public array $behaviorPackEntries = [];
	public bool $mustAccept = false; //if true, forces client to choose between accepting packs or being disconnected
	public bool $hasAddons = false;
	public bool $hasScripts = false; //if true, causes disconnect for any platform that doesn't support scripts yet
	public bool $forceServerPacks = false;
	/**
	 * @var string[]
	 * @phpstan-var array<string, string>
	 */
	public array $cdnUrls = [];
	public UuidInterface $worldTemplateId;
	public string $worldTemplateVersion;
	public bool $forceDisableVibrantVisuals;

	/**
	 * @generate-create-func
	 * @param ResourcePackInfoEntry[] $resourcePackEntries
	 * @param BehaviorPackInfoEntry[] $behaviorPackEntries
	 * @param string[]                $cdnUrls
	 * @phpstan-param list<ResourcePackInfoEntry> $resourcePackEntries
	 * @phpstan-param list<BehaviorPackInfoEntry> $behaviorPackEntries
	 * @phpstan-param array<string, string>       $cdnUrls
	 */
	public static function create(
		array $resourcePackEntries,
		array $behaviorPackEntries,
		bool $mustAccept,
		bool $hasAddons,
		bool $hasScripts,
		bool $forceServerPacks,
		array $cdnUrls,
		UuidInterface $worldTemplateId,
		string $worldTemplateVersion,
		bool $forceDisableVibrantVisuals,
	) : self{
		$result = new self;
		$result->resourcePackEntries = $resourcePackEntries;
		$result->behaviorPackEntries = $behaviorPackEntries;
		$result->mustAccept = $mustAccept;
		$result->hasAddons = $hasAddons;
		$result->hasScripts = $hasScripts;
		$result->forceServerPacks = $forceServerPacks;
		$result->cdnUrls = $cdnUrls;
		$result->worldTemplateId = $worldTemplateId;
		$result->worldTemplateVersion = $worldTemplateVersion;
		$result->forceDisableVibrantVisuals = $forceDisableVibrantVisuals;
		return $result;
	}

	public function getWorldTemplateId() : UuidInterface{ return $this->worldTemplateId; }

	public function getWorldTemplateVersion() : string{ return $this->worldTemplateVersion; }

	/** @deprecated incorrect name */
	public function isForceDisablingVibrantVisuals() : bool{ return $this->forceDisableVibrantVisuals; }

	public function isForceDisableVibrantVisuals() : bool{ return $this->forceDisableVibrantVisuals; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleResourcePacksInfo($this);
	}
}
