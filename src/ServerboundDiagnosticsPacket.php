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
use pocketmine\network\mcpe\protocol\types\EntityDiagnosticTimingInfo;
use pocketmine\network\mcpe\protocol\types\MemoryCategoryCounter;
use pocketmine\network\mcpe\protocol\types\SystemCategory;
use pocketmine\network\mcpe\protocol\types\SystemDiagnosticTimingInfo;
use pocketmine\network\mcpe\protocol\types\WhiskerScopeDataSummary;

#[DescribedFields]
class ServerboundDiagnosticsPacket extends DataPacket implements ServerboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_DIAGNOSTICS_PACKET;

	public float $avgFps;
	public float $avgServerSimTickTimeMS;
	public float $avgClientSimTickTimeMS;
	public float $avgBeginFrameTimeMS;
	public float $avgInputTimeMS;
	public float $avgRenderTimeMS;
	public float $avgEndFrameTimeMS;
	public float $avgRemainderTimePercent;
	public float $avgUnaccountedTimePercent;
	/**
	 * @var MemoryCategoryCounter[]
	 * @phpstan-var list<MemoryCategoryCounter>
	 */
	public array $memoryCategoryValues = [];
	/**
	 * @var EntityDiagnosticTimingInfo[]
	 * @phpstan-var list<EntityDiagnosticTimingInfo>
	 */
	public array $entityDiagnostics = [];
	/**
	 * @var SystemDiagnosticTimingInfo[]
	 * @phpstan-var list<SystemDiagnosticTimingInfo>
	 */
	public array $systemDiagnostics = [];
	/**
	 * >= ProtocolInfo::PROTOCOL_1_26_40 (optional since ProtocolInfo::PROTOCOL_1_26_60, a list for 1.26.40 - 1.26.50)
	 * @var SystemCategory[]|null
	 * @phpstan-var list<SystemCategory>|null
	 */
	public ?array $systemCategories = null;
	/**
	 * @var WhiskerScopeDataSummary[]
	 * @phpstan-var list<WhiskerScopeDataSummary>
	 */
	public array $whiskerScopes = [];

	/**
	 * @generate-create-func
	 * @param MemoryCategoryCounter[]      $memoryCategoryValues
	 * @param EntityDiagnosticTimingInfo[] $entityDiagnostics
	 * @param SystemDiagnosticTimingInfo[] $systemDiagnostics
	 * @param SystemCategory[]|null        $systemCategories
	 * @param WhiskerScopeDataSummary[]    $whiskerScopes
	 * @phpstan-param list<MemoryCategoryCounter>      $memoryCategoryValues
	 * @phpstan-param list<EntityDiagnosticTimingInfo> $entityDiagnostics
	 * @phpstan-param list<SystemDiagnosticTimingInfo> $systemDiagnostics
	 * @phpstan-param list<SystemCategory>|null        $systemCategories
	 * @phpstan-param list<WhiskerScopeDataSummary>    $whiskerScopes
	 */
	public static function create(
		float $avgFps,
		float $avgServerSimTickTimeMS,
		float $avgClientSimTickTimeMS,
		float $avgBeginFrameTimeMS,
		float $avgInputTimeMS,
		float $avgRenderTimeMS,
		float $avgEndFrameTimeMS,
		float $avgRemainderTimePercent,
		float $avgUnaccountedTimePercent,
		array $memoryCategoryValues,
		array $entityDiagnostics,
		array $systemDiagnostics,
		?array $systemCategories,
		array $whiskerScopes,
	) : self{
		$result = new self;
		$result->avgFps = $avgFps;
		$result->avgServerSimTickTimeMS = $avgServerSimTickTimeMS;
		$result->avgClientSimTickTimeMS = $avgClientSimTickTimeMS;
		$result->avgBeginFrameTimeMS = $avgBeginFrameTimeMS;
		$result->avgInputTimeMS = $avgInputTimeMS;
		$result->avgRenderTimeMS = $avgRenderTimeMS;
		$result->avgEndFrameTimeMS = $avgEndFrameTimeMS;
		$result->avgRemainderTimePercent = $avgRemainderTimePercent;
		$result->avgUnaccountedTimePercent = $avgUnaccountedTimePercent;
		$result->memoryCategoryValues = $memoryCategoryValues;
		$result->entityDiagnostics = $entityDiagnostics;
		$result->systemDiagnostics = $systemDiagnostics;
		$result->systemCategories = $systemCategories;
		$result->whiskerScopes = $whiskerScopes;
		return $result;
	}

	public function getAvgFps() : float{ return $this->avgFps; }

	public function getAvgServerSimTickTimeMS() : float{ return $this->avgServerSimTickTimeMS; }

	public function getAvgClientSimTickTimeMS() : float{ return $this->avgClientSimTickTimeMS; }

	public function getAvgBeginFrameTimeMS() : float{ return $this->avgBeginFrameTimeMS; }

	public function getAvgInputTimeMS() : float{ return $this->avgInputTimeMS; }

	public function getAvgRenderTimeMS() : float{ return $this->avgRenderTimeMS; }

	public function getAvgEndFrameTimeMS() : float{ return $this->avgEndFrameTimeMS; }

	public function getAvgRemainderTimePercent() : float{ return $this->avgRemainderTimePercent; }

	public function getAvgUnaccountedTimePercent() : float{ return $this->avgUnaccountedTimePercent; }

	/**
	 * @return MemoryCategoryCounter[]
	 * @phpstan-return list<MemoryCategoryCounter>
	 */
	public function getMemoryCategoryValues() : array{ return $this->memoryCategoryValues; }

	/**
	 * @return EntityDiagnosticTimingInfo[]
	 * @phpstan-return list<EntityDiagnosticTimingInfo>
	 */
	public function getEntityDiagnostics() : array{ return $this->entityDiagnostics; }

	/**
	 * @return SystemDiagnosticTimingInfo[]
	 * @phpstan-return list<SystemDiagnosticTimingInfo>
	 */
	public function getSystemDiagnostics() : array{ return $this->systemDiagnostics; }

	/**
	 * @return SystemCategory[]|null
	 * @phpstan-return list<SystemCategory>|null
	 */
	public function getSystemCategories() : ?array{ return $this->systemCategories; }

	/**
	 * @return WhiskerScopeDataSummary[]
	 * @phpstan-return list<WhiskerScopeDataSummary>
	 */
	public function getWhiskerScopes() : array{ return $this->whiskerScopes; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleServerboundDiagnostics($this);
	}
}
