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
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\describer\PacketReader;
use pocketmine\network\mcpe\protocol\describer\PacketWriter;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PacketDecodeException;

final class Protocol{

	/** @phpstan-var array<int, PacketLayout<covariant Packet>> */
	private array $byId = [];
	/** @phpstan-var array<class-string<Packet>, PacketLayout<covariant Packet>> */
	private array $byClass = [];

	/**
	 * @phpstan-param list<PacketLayout<covariant Packet>> $layouts
	 */
	public function __construct(
		public readonly string $key,
		public readonly int $network,
		public readonly string $game,
		array $layouts,
		private readonly CommonLayouts $common
	){
		foreach($layouts as $l){
			$this->byId[$l->id] = $l;
			$this->byClass[$l->packetClass] = $l;
		}
	}

	public function getCommonLayouts() : CommonLayouts{ return $this->common; }

	/**
	 * @throws PacketDecodeException
	 */
	public function readInto(Packet $packet, ByteBufferReader $in) : void{
		$layout = $this->byClass[$packet::class] ?? throw new PacketDecodeException("Packet " . $packet::class . " does not exist in protocol $this->key");
		try{
			$layout->readInto(new PacketReader($this->common, $in), $packet);
		}catch(\InvalidArgumentException $e){
			throw PacketDecodeException::wrap($e, "Invalid " . $packet::class);
		}
	}

	public function writeBody(Packet $packet, ByteBufferWriter $out) : void{
		$layout = $this->byClass[$packet::class] ?? throw new \InvalidArgumentException("Packet " . $packet::class . " does not exist in protocol $this->key");
		$layout->write(new PacketWriter($this->common, $out), $packet);
	}

	/**
	 * @throws PacketDecodeException
	 */
	public function decode(string $payload) : Packet{
		$in = new ByteBufferReader($payload);
		$id = VarInt::readUnsignedInt($in) & 0x3ff;
		$layout = $this->byId[$id] ?? throw new PacketDecodeException("Unknown packet $id");
		try{
			return $layout->read(new PacketReader($this->common, $in));
		}catch(\InvalidArgumentException $e){
			throw PacketDecodeException::wrap($e, "Invalid " . $layout->packetClass);
		}
	}

	public function encode(Packet $packet) : string{
		$layout = $this->byClass[$packet::class] ?? throw new \InvalidArgumentException("Packet " . $packet::class . " does not exist in protocol $this->key");
		$out = new ByteBufferWriter();
		VarInt::writeUnsignedInt($out, $layout->id);
		$layout->write(new PacketWriter($this->common, $out), $packet);
		return $out->getData();
	}
}
