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

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\Experiments;
use pocketmine\network\mcpe\protocol\types\resourcepacks\EditorPackType;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackStackEntry;
use function count;

class ResourcePackStackPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::RESOURCE_PACK_STACK_PACKET;

	/** @var ResourcePackStackEntry[] */
	public array $resourcePackStack = [];
	/** @var ResourcePackStackEntry[] */
	public array $behaviorPackStack = [];
	public bool $mustAccept = false;
	public string $baseGameVersion = ProtocolInfo::MINECRAFT_VERSION_NETWORK;
	public Experiments $experiments;
	/** @see EditorPackType */
	public int $editorPackTypes;

	/**
	 * @generate-create-func
	 * @param ResourcePackStackEntry[] $resourcePackStack
	 * @param ResourcePackStackEntry[] $behaviorPackStack
	 */
	public static function create(array $resourcePackStack, array $behaviorPackStack, bool $mustAccept, string $baseGameVersion, Experiments $experiments, int $editorPackTypes) : self{
		$result = new self;
		$result->resourcePackStack = $resourcePackStack;
		$result->behaviorPackStack = $behaviorPackStack;
		$result->mustAccept = $mustAccept;
		$result->baseGameVersion = $baseGameVersion;
		$result->experiments = $experiments;
		$result->editorPackTypes = $editorPackTypes;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->mustAccept = CommonTypes::getBool($in);
		if($protocolId <= ProtocolInfo::PROTOCOL_1_21_124){
			$behaviorPackCount = VarInt::readUnsignedInt($in);
			while($behaviorPackCount-- > 0){
				$this->behaviorPackStack[] = ResourcePackStackEntry::read($in);
			}
		}

		$this->resourcePackStack = CommonTypes::readList($in, ResourcePackStackEntry::read(...), ListSizeLimits::RESOURCE_PACK_STACK_ENTRIES);

		$this->baseGameVersion = CommonTypes::getString($in);
		$this->experiments = Experiments::read($in);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			$this->editorPackTypes = Byte::readUnsigned($in);
		}elseif($protocolId >= ProtocolInfo::PROTOCOL_1_20_80){
			$this->editorPackTypes = CommonTypes::getBool($in) ? EditorPackType::CORE : EditorPackType::NONE;
		}else{
			$this->editorPackTypes = EditorPackType::NONE;
		}
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::putBool($out, $this->mustAccept);
		if($protocolId <= ProtocolInfo::PROTOCOL_1_21_124){
			VarInt::writeUnsignedInt($out, count($this->behaviorPackStack));
			foreach($this->behaviorPackStack as $entry){
				$entry->write($out);
			}
		}

		VarInt::writeUnsignedInt($out, count($this->resourcePackStack));
		foreach($this->resourcePackStack as $entry){
			$entry->write($out);
		}

		CommonTypes::putString($out, $this->baseGameVersion);
		$this->experiments->write($out);
		if($protocolId >= ProtocolInfo::PROTOCOL_1_26_70){
			Byte::writeUnsigned($out, $this->editorPackTypes);
		}elseif($protocolId >= ProtocolInfo::PROTOCOL_1_20_80){
			CommonTypes::putBool($out, ($this->editorPackTypes & EditorPackType::CORE) !== 0);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleResourcePackStack($this);
	}
}
