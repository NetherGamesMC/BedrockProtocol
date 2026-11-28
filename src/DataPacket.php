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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\DataDecodeException;
use function get_class;

abstract class DataPacket implements Packet{

	public const NETWORK_ID = 0;

	public const PID_MASK = PacketHeader::ID_MASK;

	public int $senderSubId = 0;
	public int $recipientSubId = 0;

	public function pid() : int{
		return $this::NETWORK_ID;
	}

	public function getName() : string{
		return (new \ReflectionClass($this))->getShortName();
	}

	public function canBeSentBeforeLogin() : bool{
		return false;
	}

	/**
	 * @throws PacketDecodeException
	 */
	final public function decode(ByteBufferReader $in, int $protocolId) : void{
		try{
			$this->decodeHeader($in);
			$this->decodePayload($in, $protocolId);
		}catch(DataDecodeException | PacketDecodeException $e){
			throw PacketDecodeException::wrap($e, $this->getName());
		}
	}

	/**
	 * @throws DataDecodeException
	 * @throws PacketDecodeException
	 */
	protected function decodeHeader(ByteBufferReader $in) : void{
		$header = PacketHeader::read($in);
		$pid = PacketHeader::idOf($header);
		if($pid !== static::NETWORK_ID){
			//TODO: this means a logical error in the code, but how to prevent it from happening?
			throw new PacketDecodeException("Expected " . static::NETWORK_ID . " for packet ID, got $pid");
		}
		$this->senderSubId = PacketHeader::senderSubIdOf($header);
		$this->recipientSubId = PacketHeader::recipientSubIdOf($header);
	}

	/**
	 * Decodes the packet body, without the packet ID or other generic header fields.
	 *
	 * @throws PacketDecodeException
	 * @throws DataDecodeException
	 */
	abstract protected function decodePayload(ByteBufferReader $in, int $protocolId) : void;

	final public function encode(ByteBufferWriter $out, int $protocolId) : void{
		$this->encodeHeader($out);
		$this->encodePayload($out, $protocolId);
	}

	protected function encodeHeader(ByteBufferWriter $out) : void{
		PacketHeader::write($out, static::NETWORK_ID, $this->senderSubId, $this->recipientSubId);
	}

	/**
	 * Encodes the packet body, without the packet ID or other generic header fields.
	 */
	abstract protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void;

	/**
	 * @param string $name
	 *
	 * @return mixed
	 */
	public function __get($name){
		throw new \Error("Undefined property: " . get_class($this) . "::\$" . $name);
	}

	/**
	 * @param string $name
	 * @param mixed  $value
	 */
	public function __set($name, $value) : void{
		throw new \Error("Undefined property: " . get_class($this) . "::\$" . $name);
	}
}
