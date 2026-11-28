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

namespace pocketmine\network\mcpe\protocol\layout;

use function array_keys;

final class ProtocolFactory{

	/** @var array<string, Protocol> */
	private array $built = [];

	/**
	 * @phpstan-param array<string, \Closure() : Protocol> $manifest
	 */
	public function __construct(
		private readonly array $manifest
	){}

	public function has(string $key) : bool{
		return isset($this->manifest[$key]);
	}

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getKeys() : array{
		return array_keys($this->manifest);
	}

	/**
	 * @throws \InvalidArgumentException
	 */
	public function get(string $key) : Protocol{
		return $this->built[$key] ??= ($this->manifest[$key] ?? throw new \InvalidArgumentException("Unknown protocol $key"))();
	}
}
