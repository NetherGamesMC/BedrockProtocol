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
use pmmp\encoding\DataDecodeException;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\describer\DecodeBudget;
use pocketmine\network\mcpe\protocol\describer\PacketReader;
use pocketmine\network\mcpe\protocol\describer\PacketWriter;
use pocketmine\network\mcpe\protocol\layout\connection\ConnectionFormat;
use pocketmine\network\mcpe\protocol\Packet;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use function strlen;

final class Protocol{

	/** @phpstan-var array<int, PacketLayout<covariant Packet>> */
	private array $byId = [];
	/** @phpstan-var array<class-string<Packet>, PacketLayout<covariant Packet>> */
	private array $byClass = [];

	/**
	 * @phpstan-param list<PacketLayout<covariant Packet>> $layouts
	 * @param int[] $rakNetVersions
	 * @phpstan-param list<int>                          $rakNetVersions
	 */
	public function __construct(
		public readonly string $key,
		public readonly int $network,
		public readonly string $game,
		array $layouts,
		private readonly CommonLayouts $common,
		private readonly FrameLayout $frame,
		public readonly ConnectionFormat $connection,
		public readonly array $rakNetVersions
	){
		foreach($layouts as $l){
			$this->byId[$l->id] = $l;
			$this->byClass[$l->packetClass] = $l;
		}
	}

	public function getCommonLayouts() : CommonLayouts{ return $this->common; }

	public function getFrame() : FrameLayout{ return $this->frame; }

	/**
	 * @throws PacketDecodeException
	 */
	public function getPacket(string $frame) : Packet{
		return new ($this->layoutOfFrame($frame)->packetClass)();
	}

	/**
	 * @throws PacketDecodeException
	 */
	public function getPacketId(string $frame) : int{
		return $this->layoutOfFrame($frame)->id;
	}

	/**
	 * @phpstan-return PacketLayout<covariant Packet>
	 * @throws PacketDecodeException
	 */
	private function layoutOfFrame(string $frame) : PacketLayout{
		$header = $this->frame->readHeader(new ByteBufferReader($frame));
		return $this->byId[$header->id] ?? throw new PacketDecodeException("Unknown packet $header->id");
	}

	/**
	 * @throws PacketDecodeException
	 */
	public function decodeFrame(Packet $packet, string $frame, ?DecodeBudget $budget = null) : int{
		$in = new ByteBufferReader($frame);
		$header = $this->frame->readHeader($in);
		$layout = $this->byClass[$packet::class] ?? throw new PacketDecodeException("Packet " . $packet::class . " does not exist in protocol $this->key");
		try{
			$layout->readInto(new PacketReader($this->common, $in, $budget ?? new DecodeBudget()), $packet);
		}catch(\InvalidArgumentException | DataDecodeException $e){
			throw PacketDecodeException::wrap($e, "Invalid " . $layout->packetClass);
		}
		if($packet instanceof DataPacket){
			$packet->senderSubId = $header->senderSubId;
			$packet->recipientSubId = $header->recipientSubId;
		}
		return $in->getUnreadLength();
	}

	public function tryEncode(Packet $packet) : ?string{
		$layout = $this->byClass[$packet::class] ?? null;
		if($layout === null || ($layout instanceof RefusesValues && !$layout->accepts($packet))){
			return null;
		}
		return $this->encode($packet);
	}

	/**
	 * @phpstan-param class-string<Packet> $packetClass
	 */
	public function defines(string $packetClass) : bool{
		return isset($this->byClass[$packetClass]);
	}

	/**
	 * @throws PacketDecodeException
	 */
	public function readBody(Packet $packet, ByteBufferReader $in) : void{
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
	public function decode(string $payload, ?DecodeBudget $budget = null, bool $exact = false) : Packet{
		$in = new ByteBufferReader($payload);
		$header = $this->frame->readHeader($in);
		$layout = $this->byId[$header->id] ?? throw new PacketDecodeException("Unknown packet $header->id");
		try{
			$packet = $layout->read(new PacketReader($this->common, $in, $budget ?? new DecodeBudget()));
		}catch(\InvalidArgumentException | DataDecodeException $e){
			throw PacketDecodeException::wrap($e, "Invalid " . $layout->packetClass);
		}
		if($exact && $in->getUnreadLength() > 0){
			throw new PacketDecodeException($in->getUnreadLength() . " bytes of " . $layout->packetClass . " are left over");
		}
		if($packet instanceof DataPacket){
			$packet->senderSubId = $header->senderSubId;
			$packet->recipientSubId = $header->recipientSubId;
		}
		return $packet;
	}

	public function encode(Packet $packet) : string{
		$out = new ByteBufferWriter();
		$layout = $this->byClass[$packet::class] ?? throw new \InvalidArgumentException("Packet " . $packet::class . " does not exist in protocol $this->key");
		$this->frame->writeHeader($out, $packet instanceof DataPacket ? new FrameHeader($layout->id, $packet->senderSubId, $packet->recipientSubId) : new FrameHeader($layout->id));
		$layout->write(new PacketWriter($this->common, $out), $packet);
		return $out->getData();
	}

	/**
	 * @phpstan-return \Generator<int, string, void, void>
	 * @throws PacketDecodeException
	 */
	public function decodeFrames(ByteBufferReader $in) : \Generator{
		$c = 0;
		while($in->getUnreadLength() > 0){
			try{
				$length = $this->frame->readLength($in);
				if($length > $in->getUnreadLength()){
					throw new PacketDecodeException("Length $length is larger than the rest of the batch");
				}
				$buffer = $in->readByteArray($length);
			}catch(PacketDecodeException | DataDecodeException $e){
				throw new PacketDecodeException("Error decoding packet $c in batch: " . $e->getMessage(), 0, $e);
			}
			yield $buffer;
			$c++;
		}
	}

	/**
	 * @phpstan-return \Generator<int, Packet, void, void>
	 * @throws PacketDecodeException
	 */
	public function decodeBatch(ByteBufferReader $in, ?DecodeBudget $budget = null) : \Generator{
		$budget ??= new DecodeBudget();
		$c = 0;
		foreach($this->decodeFrames($in) as $buffer){
			try{
				yield $this->decode($buffer, $budget);
			}catch(PacketDecodeException $e){
				throw new PacketDecodeException("Error decoding packet $c in batch: " . $e->getMessage(), 0, $e);
			}
			$c++;
		}
	}

	/**
	 * @param Packet[] $packets
	 * @phpstan-param list<Packet> $packets
	 */
	public function encodeBatch(ByteBufferWriter $out, array $packets) : void{
		$frames = [];
		foreach($packets as $packet){
			$frames[] = $this->encode($packet);
		}
		$this->writeFrames($out, $frames);
	}

	/**
	 * @param string[] $frames
	 * @phpstan-param list<string> $frames
	 */
	public function writeFrames(ByteBufferWriter $out, array $frames) : void{
		foreach($frames as $frame){
			$this->frame->writeLength($out, strlen($frame));
			$out->writeByteArray($frame);
		}
	}
}
