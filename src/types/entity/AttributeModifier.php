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

namespace pocketmine\network\mcpe\protocol\types\entity;

final class AttributeModifier{

	/**
	 * @see AttributeModifierOperation
	 * @see AttributeModifierTargetOperand
	 */
	public function __construct(
		private string $id,
		private string $name,
		private float $amount,
		private int $operation,
		private int $operand,
		private bool $serializable //???
	){}

	public function getId() : string{ return $this->id; }

	public function getName() : string{ return $this->name; }

	public function getAmount() : float{ return $this->amount; }

	public function getOperation() : int{ return $this->operation; }

	public function getOperand() : int{ return $this->operand; }

	public function isSerializable() : bool{ return $this->serializable; }
}
