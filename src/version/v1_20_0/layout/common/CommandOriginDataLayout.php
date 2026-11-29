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
use pocketmine\network\mcpe\protocol\types\command\CommandOriginData;
use Ramsey\Uuid\Uuid;

/**
 * @phpstan-extends TypeLayout<CommandOriginData>
 */
class CommandOriginDataLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : CommandOriginData{
		$data = new CommandOriginData();
		$data->type = CommandOriginData::getTypeFromId($d->unsignedVarInt(CommandOriginData::getIdFromType($source->type)));
		$data->uuid = $d->uuid($source->uuid);
		$data->requestId = $d->string($source->requestId);
		if($data->type === CommandOriginData::ORIGIN_DEV_CONSOLE || $data->type === CommandOriginData::ORIGIN_TEST){
			$data->playerActorUniqueId = $d->signedVarLong($source->playerActorUniqueId);
		}

		return $data;
	}

	protected function createBlank() : CommandOriginData{
		$data = new CommandOriginData();
		$data->type = CommandOriginData::ORIGIN_PLAYER;
		$data->uuid = Uuid::fromString(Uuid::NIL);
		$data->requestId = '';
		$data->playerActorUniqueId = 0;
		return $data;
	}
}
