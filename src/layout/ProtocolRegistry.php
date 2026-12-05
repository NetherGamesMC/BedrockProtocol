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

use pocketmine\network\mcpe\protocol\layout\negotiation\Offer;

final class ProtocolRegistry{

	private static ?self $instance = null;

	private readonly ProtocolFactory $factory;
	private readonly ProtocolResolver $resolver;
	/** @var array<int, Protocol> */
	private array $byNumber = [];

	private function __construct(){
		$this->factory = new ProtocolFactory(require __DIR__ . '/../version/manifest.php');
		$this->resolver = new ProtocolResolver(require __DIR__ . '/../version/index.php');
	}

	public static function getInstance() : self{
		return self::$instance ??= new self();
	}

	public function getFactory() : ProtocolFactory{ return $this->factory; }

	public function getResolver() : ProtocolResolver{ return $this->resolver; }

	public function forNumber(int $number) : Protocol{
		return $this->byNumber[$number] ??= $this->factory->get($this->resolver->fromNumber($number) ?? $this->resolver->getNewest());
	}

	public function probe(string $frame) : ?Offer{
		foreach($this->resolver->getNewestByFrame() as $key){
			$protocol = $this->factory->get($key);
			$offer = $protocol->getFrame()->negotiation()->probe($frame, $protocol);
			if($offer !== null){
				return $offer;
			}
		}
		return null;
	}
}
