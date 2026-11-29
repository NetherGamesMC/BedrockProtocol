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

namespace pocketmine\network\mcpe\protocol\types\command\raw;

final class CommandParameterRawData{

	public function __construct(
		private string $name,
		private int $typeInfo,
		private bool $optional,
		private int $flags
	){}

	public function getName() : string{ return $this->name; }

	public function getTypeInfo() : int{ return $this->typeInfo; }

	public function isOptional() : bool{ return $this->optional; }

	public function getFlags() : int{ return $this->flags; }
}
