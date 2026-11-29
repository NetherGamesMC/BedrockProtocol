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

#[DescribedFields]
class UpdateSoftEnumPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::UPDATE_SOFT_ENUM_PACKET;

	public const TYPE_ADD = 0;
	public const TYPE_REMOVE = 1;
	public const TYPE_SET = 2;

	public string $enumName;
	/**
	 * @var string[]
	 * @phpstan-var list<string>
	 */
	public array $values = [];
	public int $type;

	/**
	 * @generate-create-func
	 * @param string[] $values
	 * @phpstan-param list<string> $values
	 */
	public static function create(string $enumName, array $values, int $type) : self{
		$result = new self;
		$result->enumName = $enumName;
		$result->values = $values;
		$result->type = $type;
		return $result;
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleUpdateSoftEnum($this);
	}
}
