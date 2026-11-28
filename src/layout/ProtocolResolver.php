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

use function array_merge;
use function array_unique;
use function array_values;
use function count;
use function preg_match;
use function sort;
use function str_starts_with;
use function strlen;
use function version_compare;

final class ProtocolResolver{

	/** @var array<int, list<string>> */
	private array $byNetwork = [];
	/** @var array<string, string> */
	private array $gameOf = [];
	/** @var array<int, string> */
	private array $aliases = [];
	/** @var array<string, int> */
	private array $numbers = [];
	/** @var array<class-string<FrameLayout>, string> */
	private array $newestByFrame = [];
	private ?string $newest = null;
	/** @var array<string, list<int>> */
	private array $rakNetVersions = [];

	/**
	 * @param array[] $index
	 * @phpstan-param list<array{string, int, string, int|null, class-string<FrameLayout>, list<int>}> $index [key, network number, game version, legacy alias, frame layout, RakNet versions]
	 */
	public function __construct(array $index){
		foreach($index as [$key, $network, $game, $alias, $frame, $rakNetVersions]){
			$this->rakNetVersions[$key] = $rakNetVersions;
			$this->newestByFrame[$frame] = $key;
			if($alias !== null){
				$this->aliases[$alias] = $key;
			}
			$this->byNetwork[$network][] = $key;
			$this->newest = $key;
			$this->gameOf[$key] = $game;
			$this->numbers[$key] = $alias ?? $network;
		}
	}

	public function fromNumber(int $number) : ?string{
		if(isset($this->aliases[$number])){
			return $this->aliases[$number];
		}
		$candidates = $this->byNetwork[$number] ?? [];
		return count($candidates) === 0 ? null : $candidates[count($candidates) - 1];
	}

	public function numberOf(string $key) : int{
		return $this->numbers[$key] ?? throw new \InvalidArgumentException("There is no protocol $key");
	}

	/**
	 * @return string[]
	 * @phpstan-return array<class-string<FrameLayout>, string>
	 */
	public function getNewestByFrame() : array{ return $this->newestByFrame; }

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getRakNetVersions() : array{
		$versions = array_values(array_unique(array_merge(...array_values($this->rakNetVersions))));
		sort($versions);
		return $versions;
	}

	/**
	 * @return int[]
	 * @phpstan-return list<int>
	 */
	public function getRakNetVersionsOf(string $key) : array{
		return $this->rakNetVersions[$key] ?? throw new \InvalidArgumentException("There is no protocol $key");
	}

	public function getNewest() : string{
		return $this->newest ?? throw new \LogicException("There is no protocol");
	}

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getCandidates(int $network) : array{
		return $this->byNetwork[$network] ?? [];
	}

	/**
	 * @throws AmbiguousProtocolException if several protocols send it and the game version does not tell them apart
	 */
	public function resolve(int $network, ?string $gameVersion = null) : ?string{
		if(isset($this->aliases[$network])){
			return $this->aliases[$network];
		}
		$candidates = $this->getCandidates($network);
		if(count($candidates) === 0){
			return null;
		}
		if(count($candidates) === 1){
			return $candidates[0];
		}
		if($gameVersion !== null){
			$best = null;
			foreach($candidates as $key){
				$game = $this->gameOf[$key];
				if(($gameVersion === $game || str_starts_with($gameVersion, $game . ".")) && ($best === null || strlen($game) > strlen($this->gameOf[$best]))){
					$best = $key;
				}
			}
			if($best !== null){
				return $best;
			}
			if(preg_match('/^\d+(\.\d+)+$/', $gameVersion) === 1){
				foreach($candidates as $key){
					$game = $this->gameOf[$key];
					if(version_compare($gameVersion, $game, '>=') && ($best === null || version_compare($game, $this->gameOf[$best], '>'))){
						$best = $key;
					}
				}
				if($best !== null){
					return $best;
				}
			}
		}
		throw new AmbiguousProtocolException($network, $candidates);
	}
}
