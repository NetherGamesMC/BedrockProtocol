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

namespace pocketmine\network\mcpe\protocol\types;

use pocketmine\network\mcpe\protocol\ProtocolInfo;

/**
 * >= ProtocolInfo::PROTOCOL_1_26_40. Older protocols have no null game rule type.
 */
final class NullGameRule extends GameRule{
	use GetTypeIdFromConstTrait;

	public const ID = GameRuleType::NULL;

	public function __construct(bool $isPlayerModifiable){
		parent::__construct($isPlayerModifiable);
	}
}
