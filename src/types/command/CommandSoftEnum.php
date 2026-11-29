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

namespace pocketmine\network\mcpe\protocol\types\command;

final class CommandSoftEnum{

	/**
	 * @param string[] $values
	 * @phpstan-param list<string> $values
	 */
	public function __construct(
		private string $name,
		private array $values
	){
		self::stringArrayCheck(...$this->values);
	}

	private static function stringArrayCheck(string ...$values) : void{
		//NOOP
	}

	public function getName() : string{ return $this->name; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getValues() : array{ return $this->values; }
}
