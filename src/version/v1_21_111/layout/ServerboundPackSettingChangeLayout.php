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

namespace pocketmine\network\mcpe\protocol\version\v1_21_111\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\ServerboundPackSettingChangePacket;
use pocketmine\network\mcpe\protocol\types\BoolPackSetting;
use pocketmine\network\mcpe\protocol\types\FloatPackSetting;
use pocketmine\network\mcpe\protocol\types\PackSetting;
use pocketmine\network\mcpe\protocol\types\PackSettingType;
use pocketmine\network\mcpe\protocol\types\StringArrayPackSetting;
use pocketmine\network\mcpe\protocol\types\StringPackSetting;

/**
 * @phpstan-extends PacketLayout<ServerboundPackSettingChangePacket>
 */
#[DescribesPacket(ServerboundPackSettingChangePacket::class, id: ServerboundPackSettingChangePacket::NETWORK_ID)]
class ServerboundPackSettingChangeLayout extends PacketLayout{

	protected function describe(PacketDescriber $d, Packet $p) : void{
		$p->packId = $d->uuid($p->packId ?? null);
		$p->packSetting = $this->describePackSetting($d, $p->packSetting ?? null);
	}

	protected function describePackSetting(PacketDescriber $d, ?PackSetting $setting) : PackSetting{
		$name = $d->string($setting?->getName());
		$type = PackSettingType::fromPacket($d->unsignedVarInt($setting?->getTypeId()->value));

		return match($type){
			PackSettingType::FLOAT => new FloatPackSetting($name, $d->floatLE($setting instanceof FloatPackSetting ? $setting->getValue() : null)),
			PackSettingType::BOOL => new BoolPackSetting($name, $d->bool($setting instanceof BoolPackSetting ? $setting->getValue() : null)),
			PackSettingType::STRING => new StringPackSetting($name, $d->string($setting instanceof StringPackSetting ? $setting->getValue() : null)),
			PackSettingType::STRING_ARRAY => new StringArrayPackSetting($name, $d->list(
				$setting instanceof StringArrayPackSetting ? $setting->getValue() : null,
				self::describeString(...)
			)),
		};
	}

	private static function describeString(PacketDescriber $d, ?string $value) : string{
		return $d->string($value);
	}
}
