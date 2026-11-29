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
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\EditorWorldType;
use pocketmine\network\mcpe\protocol\types\EducationUriResource;
use pocketmine\network\mcpe\protocol\types\Experiments;
use pocketmine\network\mcpe\protocol\types\GameMode;
use pocketmine\network\mcpe\protocol\types\GameRule;
use pocketmine\network\mcpe\protocol\types\LevelSettings;
use pocketmine\network\mcpe\protocol\types\NullGameRule;
use pocketmine\network\mcpe\protocol\types\PlayerPermissions;
use pocketmine\network\mcpe\protocol\types\SpawnSettings;
use function array_filter;
use const PHP_INT_MAX;

/**
 * @phpstan-extends TypeLayout<LevelSettings>
 */
class LevelSettingsLayout extends TypeLayout{
	public function describe(PacketDescriber $d, object $source) : LevelSettings{
		$s = new LevelSettings();
		$s->seed = $d->unsignedLongLE($source->seed);
		$s->spawnSettings = $d->object($source->spawnSettings, $d->getLayouts()->spawnSettings);
		$s->generator = $d->signedVarInt($source->generator);
		$s->worldGamemode = GameMode::fromPacket($d->signedVarInt($source->worldGamemode->value));
		$s->difficulty = $d->signedVarInt($source->difficulty);
		$s->spawnPosition = $d->blockPosition($source->spawnPosition, false);
		$s->hasAchievementsDisabled = $d->bool($source->hasAchievementsDisabled);
		$s->editorWorldType = $d->mapped($source->editorWorldType, static fn(PacketDescriber $d, ?bool $editor) : bool => $d->bool($editor), static fn(bool $editor) : int => $editor ? EditorWorldType::PROJECT : EditorWorldType::NON_EDITOR, static fn(int $type) : bool => $type !== EditorWorldType::NON_EDITOR);
		$s->createdInEditorMode = $d->bool($source->createdInEditorMode);
		$s->exportedFromEditorMode = $d->bool($source->exportedFromEditorMode);
		$s->time = $d->signedVarInt($source->time);
		$s->eduEditionOffer = $d->signedVarInt($source->eduEditionOffer);
		$s->hasEduFeaturesEnabled = $d->bool($source->hasEduFeaturesEnabled);
		$s->eduProductUUID = $d->string($source->eduProductUUID);
		$s->rainLevel = $d->floatLE($source->rainLevel);
		$s->lightningLevel = $d->floatLE($source->lightningLevel);
		$s->hasConfirmedPlatformLockedContent = $d->bool($source->hasConfirmedPlatformLockedContent);
		$s->isMultiplayerGame = $d->bool($source->isMultiplayerGame);
		$s->hasLANBroadcast = $d->bool($source->hasLANBroadcast);
		$s->xboxLiveBroadcastMode = $d->signedVarInt($source->xboxLiveBroadcastMode);
		$s->platformBroadcastMode = $d->signedVarInt($source->platformBroadcastMode);
		$s->commandsEnabled = $d->bool($source->commandsEnabled);
		$s->isTexturePacksRequired = $d->bool($source->isTexturePacksRequired);
		$s->gameRules = $d->map(self::withoutNullRules($source->gameRules), static fn(PacketDescriber $d, ?string $name) : string => $d->string($name), static fn(PacketDescriber $d, ?GameRule $rule) : GameRule => $d->object($rule, $d->getLayouts()->startGameGameRule), null, PHP_INT_MAX, 3);
		$s->experiments = $d->object($source->experiments, $d->getLayouts()->experiments);
		$s->hasBonusChestEnabled = $d->bool($source->hasBonusChestEnabled);
		$s->hasStartWithMapEnabled = $d->bool($source->hasStartWithMapEnabled);
		$s->defaultPlayerPermission = PlayerPermissions::fromPacket($d->signedVarInt($source->defaultPlayerPermission->value));
		$s->serverChunkTickRadius = $d->signedIntLE($source->serverChunkTickRadius);
		$s->hasLockedBehaviorPack = $d->bool($source->hasLockedBehaviorPack);
		$s->hasLockedResourcePack = $d->bool($source->hasLockedResourcePack);
		$s->isFromLockedWorldTemplate = $d->bool($source->isFromLockedWorldTemplate);
		$s->useMsaGamertagsOnly = $d->bool($source->useMsaGamertagsOnly);
		$s->isFromWorldTemplate = $d->bool($source->isFromWorldTemplate);
		$s->isWorldTemplateOptionLocked = $d->bool($source->isWorldTemplateOptionLocked);
		$s->onlySpawnV1Villagers = $d->bool($source->onlySpawnV1Villagers);
		$s->disablePersona = $d->bool($source->disablePersona);
		$s->disableCustomSkins = $d->bool($source->disableCustomSkins);
		$s->muteEmoteAnnouncements = $d->bool($source->muteEmoteAnnouncements);
		$s->vanillaVersion = $d->string($source->vanillaVersion);
		$s->limitedWorldWidth = $d->signedIntLE($source->limitedWorldWidth);
		$s->limitedWorldLength = $d->signedIntLE($source->limitedWorldLength);
		$s->isNewNether = $d->bool($source->isNewNether);
		$s->eduSharedUriResource = $d->object($source->eduSharedUriResource ?? new EducationUriResource("", ""), $d->getLayouts()->educationUriResource);
		$s->experimentalGameplayOverride = $d->optional($source->experimentalGameplayOverride, static fn(PacketDescriber $d, ?bool $v) : bool => $d->bool($v));
		$s->chatRestrictionLevel = $d->unsignedByte($source->chatRestrictionLevel);
		$s->disablePlayerInteractions = $d->bool($source->disablePlayerInteractions);

		return $s;
	}

	/**
	 * @param GameRule[] $rules
	 * @phpstan-param array<string, GameRule> $rules
	 * @return GameRule[]
	 * @phpstan-return array<string, GameRule>
	 */
	protected static function withoutNullRules(array $rules) : array{
		return array_filter($rules, static fn(GameRule $rule) : bool => !$rule instanceof NullGameRule);
	}

	protected function createBlank() : LevelSettings{
		$s = new LevelSettings();
		$s->seed = 0;
		$s->spawnSettings = new SpawnSettings(0, '', 0);
		$s->worldGamemode = GameMode::SURVIVAL;
		$s->difficulty = 0;
		$s->spawnPosition = new BlockPosition(0, 0, 0);
		$s->rainLevel = 0.0;
		$s->lightningLevel = 0.0;
		$s->commandsEnabled = false;
		$s->experiments = new Experiments([], false);

		return $s;
	}
}
