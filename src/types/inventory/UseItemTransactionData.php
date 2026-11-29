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

namespace pocketmine\network\mcpe\protocol\types\inventory;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;

class UseItemTransactionData extends TransactionData{
	use GetTypeIdFromConstTrait;

	public const ID = InventoryTransactionPacket::TYPE_USE_ITEM;

	public const ACTION_CLICK_BLOCK = 0;
	public const ACTION_CLICK_AIR = 1;
	public const ACTION_BREAK_BLOCK = 2;
	public const ACTION_USE_AS_ATTACK = 3;

	private int $actionType;
	private TriggerType $triggerType;
	private BlockPosition $blockPosition;
	private int $face;
	private int $hotbarSlot;
	/** >= ProtocolInfo::PROTOCOL_1_26_50 */
	private HandSlot $hand = HandSlot::MAINHAND;
	private ItemStackWrapper $itemInHand;
	private Vector3 $playerPosition;
	private Vector3 $clickPosition;
	private int $blockRuntimeId;
	private PredictedResult $clientInteractPrediction;
	private int $clientCooldownState;

	public function getActionType() : int{
		return $this->actionType;
	}

	public function getTriggerType() : TriggerType{ return $this->triggerType; }

	public function getBlockPosition() : BlockPosition{
		return $this->blockPosition;
	}

	public function getFace() : int{
		return $this->face;
	}

	public function getHotbarSlot() : int{
		return $this->hotbarSlot;
	}

	public function getHand() : HandSlot{ return $this->hand; }

	public function getItemInHand() : ItemStackWrapper{
		return $this->itemInHand;
	}

	public function getPlayerPosition() : Vector3{
		return $this->playerPosition;
	}

	public function getClickPosition() : Vector3{
		return $this->clickPosition;
	}

	public function getBlockRuntimeId() : int{
		return $this->blockRuntimeId;
	}

	public function getClientInteractPrediction() : PredictedResult{ return $this->clientInteractPrediction; }

	public function getClientCooldownState() : int{ return $this->clientCooldownState; }

	/**
	 * @generate-create-func
	 */
	private static function initSelf(
		int $actionType,
		TriggerType $triggerType,
		BlockPosition $blockPosition,
		int $face,
		int $hotbarSlot,
		HandSlot $hand,
		ItemStackWrapper $itemInHand,
		Vector3 $playerPosition,
		Vector3 $clickPosition,
		int $blockRuntimeId,
		PredictedResult $clientInteractPrediction,
		int $clientCooldownState,
	) : self{
		$result = new self;
		$result->actionType = $actionType;
		$result->triggerType = $triggerType;
		$result->blockPosition = $blockPosition;
		$result->face = $face;
		$result->hotbarSlot = $hotbarSlot;
		$result->hand = $hand;
		$result->itemInHand = $itemInHand;
		$result->playerPosition = $playerPosition;
		$result->clickPosition = $clickPosition;
		$result->blockRuntimeId = $blockRuntimeId;
		$result->clientInteractPrediction = $clientInteractPrediction;
		$result->clientCooldownState = $clientCooldownState;
		return $result;
	}

	/**
	 * @param NetworkInventoryAction[] $actions
	 * @phpstan-param list<NetworkInventoryAction> $actions
	 */
	public static function new(array $actions, int $actionType, TriggerType $triggerType, BlockPosition $blockPosition, int $face, int $hotbarSlot, HandSlot $hand, ItemStackWrapper $itemInHand, Vector3 $playerPosition, Vector3 $clickPosition, int $blockRuntimeId, PredictedResult $clientInteractPrediction, int $clientCooldownState) : self{
		$result = self::initSelf($actionType, $triggerType, $blockPosition, $face, $hotbarSlot, $hand, $itemInHand, $playerPosition, $clickPosition, $blockRuntimeId, $clientInteractPrediction, $clientCooldownState);
		$result->actions = $actions;
		return $result;
	}
}
