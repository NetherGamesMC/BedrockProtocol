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

namespace pocketmine\network\mcpe\protocol\types\inventory\stackresponse;

use function count;

/**
 * Spec name: ItemStackResponseInfo
 */
final class ItemStackResponse{

	public const RESULT_OK = 0;
	public const RESULT_ERROR = 1;
	//TODO: there are a ton more possible result types but we don't need them yet and they are wayyyyyy too many for me
	//to waste my time on right now...

	/**
	 * @var ItemStackResponseContainerInfo[]|null
	 * @phpstan-var list<ItemStackResponseContainerInfo>|null
	 */
	private ?array $containerInfos;

	/**
	 * Before 1.26.40, container infos are only sent (and always sent) if the result is RESULT_OK; null is written as an
	 * empty list there.
	 *
	 * @param ItemStackResponseContainerInfo[]|null $containerInfos
	 * @phpstan-param list<ItemStackResponseContainerInfo>|null $containerInfos
	 */
	public function __construct(
		private int $result,
		private int $requestId,
		?array $containerInfos = null
	){
		if($this->result !== self::RESULT_OK && $containerInfos !== null){
			if(count($containerInfos) !== 0){
				throw new \InvalidArgumentException("Container infos must be null if rejecting the request");
			}
			$containerInfos = null; //BC: older code passed an empty array
		}
		$this->containerInfos = $containerInfos;
	}

	public function getResult() : int{ return $this->result; }

	public function getRequestId() : int{ return $this->requestId; }

	/**
	 * @return ItemStackResponseContainerInfo[]|null
	 * @phpstan-return list<ItemStackResponseContainerInfo>|null
	 */
	public function getContainerInfos() : ?array{ return $this->containerInfos; }
}
