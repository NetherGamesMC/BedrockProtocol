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

namespace pocketmine\network\mcpe\protocol\types;

/**
 * @see AttributeEnvironment
 */
final class AttributeEnvironmentTransition extends AttributeEnvironmentPayload{
	public const ID = AttributeEnvironmentPayloadType::TRANSITION;

	public function __construct(
		private AttributeValue $fromAttribute,
		private AttributeValue $toAttribute,
		private AttributeEnvironmentTransitionSettings $settings
	){}

	public function getTypeId() : int{
		return self::ID;
	}

	public function getFromAttribute() : AttributeValue{ return $this->fromAttribute; }

	public function getToAttribute() : AttributeValue{ return $this->toAttribute; }

	public function getSettings() : AttributeEnvironmentTransitionSettings{ return $this->settings; }
}
