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

use pocketmine\network\mcpe\protocol\layout\attribute\DescribedFields;
use pocketmine\network\mcpe\protocol\types\camera\CameraFadeInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraFovInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSetInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraSplineInstruction;
use pocketmine\network\mcpe\protocol\types\camera\CameraTargetInstruction;

#[DescribedFields]
class CameraInstructionPacket extends DataPacket implements ClientboundPacket{
	use DescribedPacketTrait;
	public const NETWORK_ID = ProtocolInfo::CAMERA_INSTRUCTION_PACKET;

	public ?CameraSetInstruction $set = null;
	public ?bool $clear = null;
	public ?CameraFadeInstruction $fade = null;
	public ?CameraTargetInstruction $target = null;
	public ?bool $removeTarget = null;
	public ?CameraFovInstruction $fieldOfView = null;
	public ?CameraSplineInstruction $spline = null;
	public ?int $attachToEntity = null;
	public ?bool $detachFromEntity = null;

	/**
	 * @generate-create-func
	 */
	public static function create(
		?CameraSetInstruction $set,
		?bool $clear,
		?CameraFadeInstruction $fade,
		?CameraTargetInstruction $target,
		?bool $removeTarget,
		?CameraFovInstruction $fieldOfView,
		?CameraSplineInstruction $spline,
		?int $attachToEntity,
		?bool $detachFromEntity,
	) : self{
		$result = new self;
		$result->set = $set;
		$result->clear = $clear;
		$result->fade = $fade;
		$result->target = $target;
		$result->removeTarget = $removeTarget;
		$result->fieldOfView = $fieldOfView;
		$result->spline = $spline;
		$result->attachToEntity = $attachToEntity;
		$result->detachFromEntity = $detachFromEntity;
		return $result;
	}

	public function getSet() : ?CameraSetInstruction{ return $this->set; }

	public function getClear() : ?bool{ return $this->clear; }

	public function getFade() : ?CameraFadeInstruction{ return $this->fade; }

	public function getTarget() : ?CameraTargetInstruction{ return $this->target; }

	public function getRemoveTarget() : ?bool{ return $this->removeTarget; }

	public function getFieldOfView() : ?CameraFovInstruction{ return $this->fieldOfView; }

	public function getSpline() : ?CameraSplineInstruction{ return $this->spline; }

	public function getAttachToEntity() : ?int{ return $this->attachToEntity; }

	public function getDetachFromEntity() : ?bool{ return $this->detachFromEntity; }

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleCameraInstruction($this);
	}
}
