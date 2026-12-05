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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\describer\DecodeBudget;
use pocketmine\network\mcpe\protocol\layout\negotiation\Offer;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use function count;

final class ProtocolSession{

	private Protocol $protocol;
	/** @var string[] */
	private array $candidates = [];
	private int $network = 0;

	public function __construct(
		private readonly ProtocolRegistry $registry,
		private readonly DecodeBudget $budget = new DecodeBudget()
	){
		$this->protocol = $registry->getFactory()->get($registry->getResolver()->getNewest());
	}

	public function getProtocol() : Protocol{ return $this->protocol; }

	public function getBudget() : DecodeBudget{ return $this->budget; }

	public function isProvisional() : bool{ return count($this->candidates) > 1; }

	/**
	 * @throws UnsupportedProtocolException
	 */
	public function negotiate(int $network, ?string $gameVersion = null) : Protocol{
		$resolver = $this->registry->getResolver();
		try{
			$key = $resolver->resolve($network, $gameVersion);
			$this->candidates = [];
		}catch(AmbiguousProtocolException $e){
			$this->candidates = $e->candidates;
			$key = $e->candidates[count($e->candidates) - 1];
		}
		if($key === null){
			throw new UnsupportedProtocolException($network);
		}
		$this->network = $network;
		return $this->protocol = $this->registry->getFactory()->get($key);
	}

	/**
	 * @throws UnsupportedProtocolException
	 */
	public function accept(Offer $offer) : Protocol{
		return $this->negotiate($offer->network, $offer->gameVersion);
	}

	public function refine(string $gameVersion) : Protocol{
		if($this->isProvisional()){
			$this->negotiate($this->network, $gameVersion);
		}
		return $this->protocol;
	}

	/**
	 * @phpstan-return \Generator<int, Packet, void, void>
	 * @throws PacketDecodeException
	 */
	public function decodeBatch(ByteBufferReader $in) : \Generator{
		return $this->protocol->decodeBatch($in, $this->budget);
	}

	/**
	 * @param Packet[] $packets
	 * @phpstan-param list<Packet> $packets
	 */
	public function encodeBatch(ByteBufferWriter $out, array $packets) : void{
		$this->protocol->encodeBatch($out, $packets);
	}
}
