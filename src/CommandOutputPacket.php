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

use pmmp\encoding\DataDecodeException;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\command\CommandOriginData;
use pocketmine\network\mcpe\protocol\types\command\CommandOutputMessage;

#[DescribedFields]
class CommandOutputPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::COMMAND_OUTPUT_PACKET;

	public const TYPE_LAST = "lastoutput";
	public const TYPE_SILENT = "silent";
	public const TYPE_ALL = "alloutput";
	public const TYPE_DATA_SET = "dataset";

	public CommandOriginData $originData;
	public string $outputType;
	public int $successCount;
	/**
	 * @var CommandOutputMessage[]
	 * @phpstan-var list<CommandOutputMessage>
	 */
	public array $messages = [];
	public ?string $data = null;

	/**
	 * @throws DataDecodeException
	 */
	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCommandOutput($this);
	}
}
